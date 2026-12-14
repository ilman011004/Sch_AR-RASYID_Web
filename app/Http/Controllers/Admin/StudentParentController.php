<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentParent;
use App\Support\AdminContext;
use App\Support\TableQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudentParentController extends Controller
{
    private const SORT_LABELS = [
        'father_name' => ['label' => 'Nama Ayah', 'type' => 'text'],
        'mother_name' => ['label' => 'Nama Ibu', 'type' => 'text'],
        'guardian_name' => ['label' => 'Wali', 'type' => 'text'],
        'phone' => ['label' => 'Kontak', 'type' => 'code'],
        'students_count' => ['label' => 'Anak', 'type' => 'number'],
    ];

    public function index(Request $request)
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $school = AdminContext::school();
        $totalAll = StudentParent::where('school_id', $school->id)->count();

        [$sortCol, $sortDir, $isCustomSort] = TableQuery::resolveSort(
            $request,
            array_keys(self::SORT_LABELS),
            'father_name',
            'asc'
        );

        $filters = $this->extractFilters($request);
        $query = $this->filteredQuery($school->id, $filters)
            ->with(['students' => fn ($q) => $q->orderByRaw('LOWER(name) asc')])
            ->withCount('students');
        $this->applySort($query, $sortCol, $sortDir);

        $items = $query->paginate(25)->withQueryString();
        $activeFilters = $this->activeFilterLabels($filters);
        $hasActiveFilters = $activeFilters !== [] || $isCustomSort;

        return view('admin.parents.index', [
            'school' => $school,
            'items' => $items,
            'totalAll' => $totalAll,
            'filters' => $filters,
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
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        return view('admin.parents.form', [
            'school' => AdminContext::school(),
            'parent' => null,
            'educations' => StudentParent::EDUCATIONS,
            'incomes' => StudentParent::INCOMES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $data = $this->validated($request);
        $data['school_id'] = AdminContext::schoolId();

        StudentParent::create($data);

        return redirect()->route('admin.parents.index')->with('status', 'Data orang tua / wali berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $school = AdminContext::school();
        $parent = $this->findForSchool($school->id, $id)
            ->load(['students' => fn ($q) => $q->orderByRaw('LOWER(name) asc'), 'user']);

        return view('admin.parents.form', [
            'school' => $school,
            'parent' => $parent,
            'educations' => StudentParent::EDUCATIONS,
            'incomes' => StudentParent::INCOMES,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $parent = $this->findForSchool(AdminContext::schoolId(), $id);
        $parent->update($this->validated($request));

        return redirect()->route('admin.parents.index')->with('status', 'Perubahan data orang tua / wali disimpan.');
    }

    public function destroy(int $id): RedirectResponse
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $parent = $this->findForSchool(AdminContext::schoolId(), $id);
        $parent->delete();

        return redirect()->route('admin.parents.index')->with('status', 'Data orang tua / wali dihapus.');
    }

    /** Unduh CSV data orang tua / wali (UTF-8) mengikuti filter dan urutan aktif. */
    public function export(Request $request)
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $school = AdminContext::school();
        [$sortCol, $sortDir] = TableQuery::resolveSort($request, array_keys(self::SORT_LABELS), 'father_name', 'asc');
        $filters = $this->extractFilters($request);

        $query = $this->filteredQuery($school->id, $filters)
            ->with(['students' => fn ($q) => $q->orderByRaw('LOWER(name) asc')])
            ->withCount('students');
        $this->applySort($query, $sortCol, $sortDir);
        $rows = $query->get();

        $headers = [
            'Nama Ayah', 'NIK Ayah', 'Pekerjaan Ayah', 'Pendidikan Ayah', 'Penghasilan Ayah',
            'Nama Ibu', 'NIK Ibu', 'Pekerjaan Ibu', 'Pendidikan Ibu', 'Penghasilan Ibu',
            'Nama Wali', 'Hubungan Wali', 'Pekerjaan Wali',
            'No. HP / WA', 'Email', 'Alamat', 'Jumlah Anak', 'Daftar Anak (Siswa)', 'Catatan',
        ];

        $filename = 'data-orang-tua-'.$school->slug.'-'.now()->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($rows, $headers) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers);

            foreach ($rows as $p) {
                $children = $p->students
                    ->map(fn ($s) => $s->class_name ? "{$s->name} ({$s->class_name})" : $s->name)
                    ->implode('; ');

                $line = [
                    $p->father_name,
                    $p->father_nik,
                    $p->father_job,
                    $p->father_education,
                    $p->father_income,
                    $p->mother_name,
                    $p->mother_nik,
                    $p->mother_job,
                    $p->mother_education,
                    $p->mother_income,
                    $p->guardian_name,
                    $p->guardian_relation,
                    $p->guardian_job,
                    $p->phone,
                    $p->email,
                    $p->address,
                    $p->students_count,
                    $children,
                    $p->notes,
                ];

                fputcsv($out, array_map([$this, 'safeCell'], $line));
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // ------------------------------------------------------------------

    private function ensureJenjang(): ?RedirectResponse
    {
        if (AdminContext::school()->isFoundation()) {
            return redirect()->route('admin.dashboard')
                ->with('status', 'Data orang tua hanya berlaku untuk jenjang pendidikan (PAUD, SD, SMP, SMA). Pilih jenjang di sidebar terlebih dahulu.');
        }

        return null;
    }

    private function findForSchool(int $schoolId, int $id): StudentParent
    {
        return StudentParent::where('school_id', $schoolId)->findOrFail($id);
    }

    private function validated(Request $request): array
    {
        $valid = $request->validate([
            'father_name' => 'nullable|string|max:150|required_without_all:mother_name,guardian_name',
            'father_nik' => 'nullable|string|max:20',
            'father_job' => 'nullable|string|max:150',
            'father_education' => 'nullable|string|max:60',
            'father_income' => 'nullable|string|max:80',
            'mother_name' => 'nullable|string|max:150',
            'mother_nik' => 'nullable|string|max:20',
            'mother_job' => 'nullable|string|max:150',
            'mother_education' => 'nullable|string|max:60',
            'mother_income' => 'nullable|string|max:80',
            'guardian_name' => 'nullable|string|max:150',
            'guardian_relation' => 'nullable|string|max:80',
            'guardian_job' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'address' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
        ], [
            'father_name.required_without_all' => 'Isi minimal salah satu: Nama Ayah, Nama Ibu, atau Nama Wali.',
        ], [
            'father_name' => 'nama ayah',
            'father_nik' => 'NIK ayah',
            'father_job' => 'pekerjaan ayah',
            'father_education' => 'pendidikan ayah',
            'father_income' => 'penghasilan ayah',
            'mother_name' => 'nama ibu',
            'mother_nik' => 'NIK ibu',
            'mother_job' => 'pekerjaan ibu',
            'mother_education' => 'pendidikan ibu',
            'mother_income' => 'penghasilan ibu',
            'guardian_name' => 'nama wali',
            'guardian_relation' => 'hubungan wali',
            'guardian_job' => 'pekerjaan wali',
            'phone' => 'nomor HP / WA',
            'email' => 'email',
            'address' => 'alamat',
            'notes' => 'catatan',
        ]);

        if (! empty($valid['email'])) {
            $valid['email'] = mb_strtolower(trim($valid['email']));
        }

        return $valid;
    }

    private function extractFilters(Request $request): array
    {
        return [
            'q' => trim((string) $request->query('q', '')),
            'father_name' => trim((string) $request->query('father_name', '')),
            'mother_name' => trim((string) $request->query('mother_name', '')),
            'guardian_name' => trim((string) $request->query('guardian_name', '')),
            'contact' => trim((string) $request->query('contact', '')),
            'student_name' => trim((string) $request->query('student_name', '')),
        ];
    }

    private function filteredQuery(int $schoolId, array $filters): Builder
    {
        $query = StudentParent::where('school_id', $schoolId);

        if ($filters['q'] !== '') {
            $pattern = TableQuery::likePattern($filters['q']);
            $query->where(function (Builder $w) use ($pattern) {
                $w->whereRaw("LOWER(COALESCE(father_name, '')) LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("LOWER(COALESCE(mother_name, '')) LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("LOWER(COALESCE(guardian_name, '')) LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("LOWER(COALESCE(phone, '')) LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("LOWER(COALESCE(email, '')) LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereHas('students', fn (Builder $s) => $s->whereRaw("LOWER(COALESCE(name, '')) LIKE ? ESCAPE '!'", [$pattern]));
            });
        }

        if ($filters['father_name'] !== '') {
            TableQuery::whereAnyLike($query, ["COALESCE(father_name, '')", "COALESCE(father_job, '')"], $filters['father_name']);
        }

        if ($filters['mother_name'] !== '') {
            TableQuery::whereAnyLike($query, ["COALESCE(mother_name, '')", "COALESCE(mother_job, '')"], $filters['mother_name']);
        }

        if ($filters['guardian_name'] !== '') {
            TableQuery::whereAnyLike($query, ["COALESCE(guardian_name, '')", "COALESCE(guardian_relation, '')"], $filters['guardian_name']);
        }

        if ($filters['contact'] !== '') {
            TableQuery::whereAnyLike($query, ["COALESCE(phone, '')", "COALESCE(email, '')"], $filters['contact']);
        }

        if ($filters['student_name'] !== '') {
            $pattern = TableQuery::likePattern($filters['student_name']);
            $query->whereHas('students', fn (Builder $s) => $s->whereRaw("LOWER(COALESCE(name, '')) LIKE ? ESCAPE '!'", [$pattern]));
        }

        return $query;
    }

    private function applySort(Builder $query, string $sortCol, string $sortDir): void
    {
        match ($sortCol) {
            'mother_name' => $query->orderByRaw("CASE WHEN COALESCE(mother_name, '') = '' THEN 1 ELSE 0 END ASC")
                ->orderByRaw("LOWER(COALESCE(mother_name, '')) {$sortDir}"),
            'guardian_name' => $query->orderByRaw("CASE WHEN COALESCE(guardian_name, '') = '' THEN 1 ELSE 0 END ASC")
                ->orderByRaw("LOWER(COALESCE(guardian_name, '')) {$sortDir}"),
            'phone' => $query->orderByRaw("CASE WHEN COALESCE(phone, '') = '' THEN 1 ELSE 0 END ASC")
                ->orderByRaw("LOWER(COALESCE(phone, '')) {$sortDir}"),
            'students_count' => $query->orderBy('students_count', $sortDir),
            default => $query->orderByRaw("CASE WHEN COALESCE(NULLIF(father_name, ''), NULLIF(mother_name, ''), NULLIF(guardian_name, ''), '') = '' THEN 1 ELSE 0 END ASC")
                ->orderByRaw("LOWER(COALESCE(NULLIF(father_name, ''), NULLIF(mother_name, ''), NULLIF(guardian_name, ''), '')) {$sortDir}"),
        };

        $query->orderBy('student_parents.id', 'desc');
    }

    private function activeFilterLabels(array $filters): array
    {
        $chips = [];

        if ($filters['q'] !== '') {
            $chips[] = 'Cari: "'.$filters['q'].'"';
        }
        if ($filters['father_name'] !== '') {
            $chips[] = 'Ayah: "'.$filters['father_name'].'"';
        }
        if ($filters['mother_name'] !== '') {
            $chips[] = 'Ibu: "'.$filters['mother_name'].'"';
        }
        if ($filters['guardian_name'] !== '') {
            $chips[] = 'Wali: "'.$filters['guardian_name'].'"';
        }
        if ($filters['contact'] !== '') {
            $chips[] = 'Kontak: "'.$filters['contact'].'"';
        }
        if ($filters['student_name'] !== '') {
            $chips[] = 'Anak: "'.$filters['student_name'].'"';
        }

        return $chips;
    }

    public function safeCell(mixed $value): string
    {
        $value = (string) $value;

        return $value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true) ? "'".$value : $value;
    }
}
