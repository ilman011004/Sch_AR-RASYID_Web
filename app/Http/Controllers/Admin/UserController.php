<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\User;
use App\Support\TableQuery;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Super admin : mengelola semua akun panel admin.
 * Admin sekolah: hanya membuat/mengelola OPERATOR di sekolahnya sendiri.
 * Akun orang tua/wali (role "parent") dibuat sendiri lewat halaman PPDB dan tidak dikelola di sini.
 */
class UserController extends Controller
{
    private const SORT_LABELS = [
        'name' => ['label' => 'Nama', 'type' => 'text'],
        'email' => ['label' => 'Email', 'type' => 'text'],
        'role' => ['label' => 'Peran', 'type' => 'text'],
        'school' => ['label' => 'Sekolah', 'type' => 'text'],
        'is_active' => ['label' => 'Status', 'type' => 'bool'],
    ];

    public function index(Request $request)
    {
        $me = $request->user();
        $isSuper = $me->isSuperAdmin();
        $roles = config('school.roles');
        $schools = $isSuper ? School::orderBy('sort')->orderBy('id')->get() : collect();

        $query = User::with('school')
            ->where('role', '!=', 'parent')
            ->when(! $isSuper, fn ($q) => $q->where('school_id', $me->school_id)->where('role', 'operator'));

        $totalAll = (clone $query)->count();

        $q = trim((string) $request->query('q', ''));
        $name = trim((string) $request->query('name', ''));
        $email = trim((string) $request->query('email', ''));
        $role = trim((string) $request->query('role', ''));
        $school = trim((string) $request->query('school', ''));
        $isActive = trim((string) $request->query('is_active', ''));

        $activeFilters = [];

        if ($q !== '') {
            TableQuery::whereAnyLike($query, ['users.name', 'users.email'], $q);
            $activeFilters[] = 'Cari: "'.$q.'"';
        }
        if ($name !== '') {
            TableQuery::whereLike($query, 'users.name', $name);
            $activeFilters[] = 'Nama: "'.$name.'"';
        }
        if ($email !== '') {
            TableQuery::whereLike($query, 'users.email', $email);
            $activeFilters[] = 'Email: "'.$email.'"';
        }
        if ($isSuper && $role !== '' && array_key_exists($role, $roles)) {
            $query->where('users.role', $role);
            $activeFilters[] = 'Peran: '.$roles[$role];
        } else {
            $role = '';
        }
        if ($isSuper && $school !== '') {
            if ($school === 'none') {
                $query->whereNull('users.school_id');
                $activeFilters[] = 'Sekolah: Semua Sekolah';
            } elseif (ctype_digit($school) && $schools->contains('id', (int) $school)) {
                $query->where('users.school_id', (int) $school);
                $activeFilters[] = 'Sekolah: '.$schools->firstWhere('id', (int) $school)->name;
            } else {
                $school = '';
            }
        } else {
            $school = '';
        }
        if ($isActive === '1') {
            $query->where('users.is_active', true);
            $activeFilters[] = 'Status: Aktif';
        } elseif ($isActive === '0') {
            $query->where('users.is_active', false);
            $activeFilters[] = 'Status: Nonaktif';
        } else {
            $isActive = '';
        }

        [$sortCol, $sortDir, $isCustomSort] = TableQuery::resolveSort(
            $request,
            array_keys(self::SORT_LABELS),
            'role',
            'asc'
        );

        match ($sortCol) {
            'name' => $query->orderByRaw("LOWER(users.name) {$sortDir}"),
            'email' => $query->orderByRaw("LOWER(users.email) {$sortDir}"),
            'school' => $query->orderByRaw('CASE WHEN users.school_id IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy(
                    School::selectRaw('LOWER(name)')
                        ->whereColumn('schools.id', 'users.school_id')
                        ->limit(1),
                    $sortDir
                ),
            'is_active' => $query->orderBy('users.is_active', $sortDir),
            default => $query->orderByRaw("LOWER(users.role) {$sortDir}"),
        };

        $users = $query->orderByRaw('LOWER(users.name) asc')->get();

        $hasActiveFilters = $activeFilters !== [] || $isCustomSort;

        return view('admin.users.index', [
            'users' => $users,
            'totalAll' => $totalAll,
            'isSuper' => $isSuper,
            'roles' => $roles,
            'schools' => $schools,
            'filters' => compact('q', 'name', 'email', 'role', 'school', 'isActive'),
            'activeSort' => $sortCol,
            'activeDir' => $sortDir,
            'isCustomSort' => $isCustomSort,
            'sortLabels' => self::SORT_LABELS,
            'activeFilters' => $activeFilters,
            'hasActiveFilters' => $hasActiveFilters,
        ]);
    }

    public function create()
    {
        return view('admin.users.form', $this->formData(null));
    }

    public function store(Request $request)
    {
        $me = $request->user();
        $data = $this->validated($request, null);

        $role = $me->isSuperAdmin() ? $data['role'] : 'operator';

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $role,
            'school_id' => $this->schoolFor($me, $role, $data['school_id'] ?? null),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.users.index')->with('status', 'Akun dibuat.');
    }

    public function edit(Request $request, User $user)
    {
        $this->authorizeTarget($request, $user);

        return view('admin.users.form', $this->formData($user));
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeTarget($request, $user);

        $me = $request->user();
        $data = $this->validated($request, $user);

        $update = [
            'name' => $data['name'],
            'email' => $data['email'],
            // Tidak boleh menonaktifkan akun sendiri.
            'is_active' => $user->is($me) ? true : $request->boolean('is_active'),
        ];

        if ($me->isSuperAdmin() && ! $user->is($me)) {
            $update['role'] = $data['role'];
            $update['school_id'] = $this->schoolFor($me, $data['role'], $data['school_id'] ?? null);
        }

        if (! empty($data['password'])) {
            $update['password'] = $data['password'];
        }

        $user->update($update);

        return redirect()->route('admin.users.index')->with('status', 'Akun diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        $this->authorizeTarget($request, $user);
        abort_if($user->is($request->user()), 403, 'Tidak bisa menghapus akun sendiri.');

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'Akun dihapus.');
    }

    // ------------------------------------------------------------------

    private function authorizeTarget(Request $request, User $target): void
    {
        // Akun orang tua tidak dikelola dari panel ini (siapa pun perannya).
        abort_if($target->isParent(), 404);

        $me = $request->user();

        if ($me->isSuperAdmin()) {
            return;
        }

        abort_unless($target->school_id === $me->school_id && $target->role === 'operator', 403);
    }

    private function schoolFor(User $me, string $role, int|string|null $requested): ?int
    {
        if (! $me->isSuperAdmin()) {
            return $me->school_id;
        }

        return $role === 'super_admin' ? null : (int) $requested;
    }

    private function formData(?User $user): array
    {
        return [
            'target' => $user,
            'schools' => School::orderBy('sort')->orderBy('id')->get(),
            'roles' => config('school.roles'), // sengaja tanpa "parent"
        ];
    }

    private function validated(Request $request, ?User $user): array
    {
        $me = $request->user();
        $creating = $user === null;

        $rules = [
            'name' => 'required|string|max:150',
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => [$creating ? 'required' : 'nullable', 'confirmed', Password::min(10)],
            'is_active' => 'boolean',
        ];

        if ($me->isSuperAdmin()) {
            $rules['role'] = ['required', Rule::in(array_keys(config('school.roles')))];
            $rules['school_id'] = [
                Rule::requiredIf(fn () => $request->input('role') !== 'super_admin'),
                'nullable', 'integer', 'exists:schools,id',
            ];
        }

        return $request->validate($rules, [], [
            'name' => 'nama', 'password' => 'kata sandi', 'role' => 'peran', 'school_id' => 'sekolah',
        ]);
    }
}