<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentParent;
use App\Support\AdminContext;
use App\Support\PpdbStudentSync;
use App\Support\TableQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    private const SORT_LABELS = [
        'nis' => ['label' => 'NIS / NISN', 'type' => 'code'],
        'name' => ['label' => 'Nama Siswa', 'type' => 'text'],
        'gender' => ['label' => 'L/P', 'type' => 'text'],
        'class_name' => ['label' => 'Kelas', 'type' => 'text'],
        'entry_year' => ['label' => 'Tahun', 'type' => 'number'],
        'parent' => ['label' => 'Orang Tua / Wali', 'type' => 'text'],
        'status' => ['label' => 'Status', 'type' => 'text'],
    ];

    public function index(Request $request)
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $school = AdminContext::school();
        $totalAll = Student::where('school_id', $school->id)->count();
        $pendingSyncCount = Registration::where('school_id', $school->id)
            ->where('status', 'diterima')
            ->whereDoesntHave('student')
            ->count();

        [$sortCol, $sortDir, $isCustomSort] = TableQuery::resolveSort(
            $request,
            array_keys(self::SORT_LABELS),
            'name',
            'asc'
        );

        $filters = $this->extractFilters($request);
        $query = $this->filteredQuery($school->id, $filters)->with(['parent', 'registration']);
        $this->applySort($query, $sortCol, $sortDir);

        $items = $query->paginate(25)->withQueryString();
        $activeFilters = $this->activeFilterLabels($filters);
        $hasActiveFilters = $activeFilters !== [] || $isCustomSort;

        $years = Student::where('school_id', $school->id)
            ->whereNotNull('entry_year')
            ->select('entry_year')
            ->distinct()
            ->orderByDesc('entry_year')
            ->pluck('entry_year');

        return view('admin.students.index', [
            'school' => $school,
            'items' => $items,
            'totalAll' => $totalAll,
            'pendingSyncCount' => $pendingSyncCount,
            'years' => $years,
            'statuses' => Student::STATUSES,
            'genders' => Student::GENDERS,
            'filters' => $filters,
            'activeSort' => $sortCol,
            'activeDir' => $sortDir,
            'isCustomSort' => $isCustomSort,
            'sortLabels' => self::SORT_LABELS,
            'activeFilters' => $activeFilters,
            'hasActiveFilters' => $hasActiveFilters,
        ]);
    }

    public function create(Request $request)
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $school = AdminContext::school();
        $preselectedParent = (int) $request->query('parent_id');
        if ($preselectedParent > 0 && ! StudentParent::where('school_id', $school->id)->whereKey($preselectedParent)->exists()) {
            $preselectedParent = 0;
        }

        return view('admin.students.form', [
            'school' => $school,
            'student' => null,
            'parents' => $this->schoolParents($school->id),
            'preselectedParent' => $preselectedParent,
            'statuses' => Student::STATUSES,
            'genders' => Student::GENDERS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $school = AdminContext::school();
        $this->persist($request, $school, null);

        return redirect()->route('admin.students.index')->with('status', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $school = AdminContext::school();
        $student = $this->findForSchool($school->id, $id)->load(['parent', 'registration']);

        return view('admin.students.form', [
            'school' => $school,
            'student' => $student,
            'parents' => $this->schoolParents($school->id),
            'preselectedParent' => 0,
            'statuses' => Student::STATUSES,
            'genders' => Student::GENDERS,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $school = AdminContext::school();
        $student = $this->findForSchool($school->id, $id);
        $this->persist($request, $school, $student);

        return redirect()->route('admin.students.index')->with('status', 'Perubahan data siswa disimpan.');
    }

    public function destroy(int $id): RedirectResponse
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $student = $this->findForSchool(AdminContext::schoolId(), $id);

        if ($student->photo) {
            Storage::disk('local')->delete($student->photo);
        }

        $student->delete();

        return redirect()->route('admin.students.index')->with('status', 'Data siswa dihapus.');
    }

    /** Salin semua pendaftar PPDB berstatus Diterima di sekolah aktif yang belum masuk Data Siswa. */
    public function syncPpdb(): RedirectResponse
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $count = PpdbStudentSync::syncAcceptedForSchool(AdminContext::schoolId());

        return redirect()->route('admin.students.index')->with(
            'status',
            $count > 0
                ? "{$count} siswa diterima dari PPDB berhasil disalin ke Data Siswa & Orang Tua."
                : 'Semua pendaftar PPDB berstatus Diterima sudah tercatat di Data Siswa.'
        );
    }

    /** Pas foto siswa disimpan di disk privat; hanya admin sekolah bersangkutan / super admin yang bisa melihat. */
    public function photo(int $id)
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $student = $this->findForSchool(AdminContext::schoolId(), $id);
        abort_unless($student->photo && Storage::disk('local')->exists($student->photo), 404);

        return response()->file(Storage::disk('local')->path($student->photo), [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /** Unduh CSV data siswa (UTF-8) mengikuti filter dan urutan aktif. */
    public function export(Request $request)
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $school = AdminContext::school();
        [$sortCol, $sortDir] = TableQuery::resolveSort($request, array_keys(self::SORT_LABELS), 'name', 'asc');
        $filters = $this->extractFilters($request);

        $query = $this->filteredQuery($school->id, $filters)->with(['parent', 'registration']);
        $this->applySort($query, $sortCol, $sortDir);
        $rows = $query->get();

        $headers = [
            'NIS', 'NISN', 'Nama Siswa', 'NIK', 'L/P', 'Tempat Lahir', 'Tanggal Lahir', 'Agama',
            'Kelas', 'Tahun Masuk', 'Status', 'Alamat', 'Asal Sekolah',
            'Nama Ayah', 'Nama Ibu', 'Nama Wali', 'No. HP / WA', 'Email Orang Tua', 'No. PPDB', 'Catatan',
        ];

        $filename = 'data-siswa-'.$school->slug.'-'.now()->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($rows, $headers) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers);

            foreach ($rows as $s) {
                $line = [
                    $s->nis,
                    $s->nisn,
                    $s->name,
                    $s->nik,
                    $s->gender,
                    $s->birth_place,
                    $s->birth_date?->format('d/m/Y'),
                    $s->religion,
                    $s->class_name,
                    $s->entry_year,
                    $s->statusLabel(),
                    $s->address,
                    $s->previous_school,
                    $s->parent?->father_name,
                    $s->parent?->mother_name,
                    $s->parent?->guardian_name,
                    $s->parent?->phone,
                    $s->parent?->email,
                    $s->registration?->reg_number,
                    $s->notes,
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
                ->with('status', 'Data siswa hanya berlaku untuk jenjang pendidikan (PAUD, SD, SMP, SMA). Pilih jenjang di sidebar terlebih dahulu.');
        }

        return null;
    }

    private function findForSchool(int $schoolId, int $id): Student
    {
        return Student::where('school_id', $schoolId)->findOrFail($id);
    }

    private function schoolParents(int $schoolId)
    {
        return StudentParent::where('school_id', $schoolId)
            ->orderByRaw("LOWER(COALESCE(NULLIF(father_name, ''), NULLIF(mother_name, ''), NULLIF(guardian_name, ''), '')) asc")
            ->orderBy('id', 'desc')
            ->get();
    }

    private function persist(Request $request, School $school, ?Student $student): Student
    {
        $parentMode = $request->input('parent_mode', 'existing');

        $rules = [
            'nis' => 'nullable|string|max:30',
            'nisn' => 'nullable|string|max:20',
            'name' => 'required|string|max:150',
            'nik' => 'nullable|string|max:20',
            'gender' => ['required', Rule::in(array_keys(Student::GENDERS))],
            'birth_place' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date',
            'religion' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:1000',
            'previous_school' => 'nullable|string|max:150',
            'class_name' => 'nullable|string|max:50',
            'entry_year' => 'nullable|integer|min:1990|max:2100',
            'status' => ['required', Rule::in(array_keys(Student::STATUSES))],
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'notes' => 'nullable|string|max:1000',
            'parent_mode' => ['nullable', Rule::in(['existing', 'new', 'none'])],
            'student_parent_id' => [
                'nullable',
                'integer',
                Rule::exists('student_parents', 'id')->where('school_id', $school->id),
            ],
        ];

        if ($parentMode === 'new') {
            $rules += [
                'new_father_name' => 'nullable|string|max:150|required_without_all:new_mother_name,new_guardian_name',
                'new_father_job' => 'nullable|string|max:150',
                'new_mother_name' => 'nullable|string|max:150',
                'new_mother_job' => 'nullable|string|max:150',
                'new_guardian_name' => 'nullable|string|max:150',
                'new_phone' => 'nullable|string|max:30',
                'new_email' => 'nullable|email|max:150',
            ];
        }

        $valid = $request->validate($rules, [
            'new_father_name.required_without_all' => 'Isi minimal salah satu: Nama Ayah, Nama Ibu, atau Nama Wali.',
        ], [
            'nis' => 'NIS',
            'nisn' => 'NISN',
            'name' => 'nama siswa',
            'nik' => 'NIK',
            'gender' => 'jenis kelamin',
            'birth_place' => 'tempat lahir',
            'birth_date' => 'tanggal lahir',
            'religion' => 'agama',
            'address' => 'alamat',
            'previous_school' => 'asal sekolah',
            'class_name' => 'kelas',
            'entry_year' => 'tahun masuk',
            'status' => 'status',
            'photo' => 'pas foto',
            'notes' => 'catatan',
            'student_parent_id' => 'orang tua / wali',
            'new_father_name' => 'nama ayah',
            'new_mother_name' => 'nama ibu',
            'new_guardian_name' => 'nama wali',
            'new_phone' => 'nomor HP / WA',
            'new_email' => 'email orang tua',
        ]);

        return DB::transaction(function () use ($request, $school, $student, $valid, $parentMode) {
            $parentId = null;

            if ($parentMode === 'new') {
                $createdParent = StudentParent::create([
                    'school_id' => $school->id,
                    'father_name' => $valid['new_father_name'] ?? null,
                    'father_job' => $valid['new_father_job'] ?? null,
                    'mother_name' => $valid['new_mother_name'] ?? null,
                    'mother_job' => $valid['new_mother_job'] ?? null,
                    'guardian_name' => $valid['new_guardian_name'] ?? null,
                    'phone' => $valid['new_phone'] ?? null,
                    'email' => ! empty($valid['new_email']) ? mb_strtolower($valid['new_email']) : null,
                    'address' => $valid['address'] ?? null,
                ]);
                $parentId = $createdParent->id;
            } elseif ($parentMode === 'existing') {
                $parentId = ! empty($valid['student_parent_id']) ? (int) $valid['student_parent_id'] : null;
            }

            $data = [
                'school_id' => $school->id,
                'student_parent_id' => $parentId,
                'nis' => $valid['nis'] ?? null,
                'nisn' => $valid['nisn'] ?? null,
                'name' => $valid['name'],
                'nik' => $valid['nik'] ?? null,
                'gender' => $valid['gender'],
                'birth_place' => $valid['birth_place'] ?? null,
                'birth_date' => $valid['birth_date'] ?? null,
                'religion' => $valid['religion'] ?? null,
                'address' => $valid['address'] ?? null,
                'previous_school' => $valid['previous_school'] ?? null,
                'class_name' => $valid['class_name'] ?? null,
                'entry_year' => ! empty($valid['entry_year']) ? (int) $valid['entry_year'] : null,
                'status' => $valid['status'],
                'notes' => $valid['notes'] ?? null,
            ];

            if ($request->hasFile('photo')) {
                $data['photo'] = $request->file('photo')->store('students/'.$school->id, 'local');
                if ($student && $student->photo) {
                    Storage::disk('local')->delete($student->photo);
                }
            } elseif ($student && $request->boolean('remove_photo') && $student->photo) {
                Storage::disk('local')->delete($student->photo);
                $data['photo'] = null;
            }

            if ($student) {
                $student->update($data);

                return $student;
            }

            return Student::create($data);
        });
    }

    private function extractFilters(Request $request): array
    {
        $gender = trim((string) $request->query('gender', ''));
        $status = trim((string) $request->query('status', ''));

        return [
            'q' => trim((string) $request->query('q', '')),
            'nis' => trim((string) $request->query('nis', '')),
            'name' => trim((string) $request->query('name', '')),
            'gender' => array_key_exists($gender, Student::GENDERS) ? $gender : '',
            'class_name' => trim((string) $request->query('class_name', '')),
            'entry_year' => (int) $request->query('entry_year'),
            'parent' => trim((string) $request->query('parent', '')),
            'status' => array_key_exists($status, Student::STATUSES) ? $status : '',
        ];
    }

    private function filteredQuery(int $schoolId, array $filters): Builder
    {
        $query = Student::where('school_id', $schoolId);

        if ($filters['q'] !== '') {
            $pattern = TableQuery::likePattern($filters['q']);
            $query->where(function (Builder $w) use ($pattern) {
                $w->whereRaw("LOWER(COALESCE(students.name, '')) LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("LOWER(COALESCE(students.nis, '')) LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("LOWER(COALESCE(students.nisn, '')) LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("LOWER(COALESCE(students.nik, '')) LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("LOWER(COALESCE(students.class_name, '')) LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereHas('parent', function (Builder $p) use ($pattern) {
                        $p->whereRaw("LOWER(COALESCE(father_name, '')) LIKE ? ESCAPE '!'", [$pattern])
                            ->orWhereRaw("LOWER(COALESCE(mother_name, '')) LIKE ? ESCAPE '!'", [$pattern])
                            ->orWhereRaw("LOWER(COALESCE(guardian_name, '')) LIKE ? ESCAPE '!'", [$pattern])
                            ->orWhereRaw("LOWER(COALESCE(phone, '')) LIKE ? ESCAPE '!'", [$pattern]);
                    });
            });
        }

        if ($filters['nis'] !== '') {
            TableQuery::whereAnyLike($query, ["COALESCE(students.nis, '')", "COALESCE(students.nisn, '')"], $filters['nis']);
        }

        if ($filters['name'] !== '') {
            TableQuery::whereAnyLike($query, ["COALESCE(students.name, '')", "COALESCE(students.nik, '')"], $filters['name']);
        }

        if ($filters['gender'] !== '') {
            $query->where('students.gender', $filters['gender']);
        }

        if ($filters['class_name'] !== '') {
            TableQuery::whereLike($query, "COALESCE(students.class_name, '')", $filters['class_name']);
        }

        if ($filters['entry_year'] > 0) {
            $query->where('students.entry_year', $filters['entry_year']);
        }

        if ($filters['parent'] !== '') {
            $pattern = TableQuery::likePattern($filters['parent']);
            $query->whereHas('parent', function (Builder $p) use ($pattern) {
                $p->whereRaw("LOWER(COALESCE(father_name, '')) LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("LOWER(COALESCE(mother_name, '')) LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("LOWER(COALESCE(guardian_name, '')) LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("LOWER(COALESCE(phone, '')) LIKE ? ESCAPE '!'", [$pattern]);
            });
        }

        if ($filters['status'] !== '') {
            $query->where('students.status', $filters['status']);
        }

        return $query;
    }

    private function applySort(Builder $query, string $sortCol, string $sortDir): void
    {
        match ($sortCol) {
            'nis' => $query->orderByRaw("CASE WHEN COALESCE(students.nis, '') = '' THEN 1 ELSE 0 END ASC")
                ->orderByRaw("LOWER(COALESCE(students.nis, '')) {$sortDir}")
                ->orderByRaw("LOWER(COALESCE(students.nisn, '')) {$sortDir}"),
            'gender' => $query->orderBy('students.gender', $sortDir),
            'class_name' => $query->orderByRaw("CASE WHEN COALESCE(students.class_name, '') = '' THEN 1 ELSE 0 END ASC")
                ->orderByRaw("LOWER(COALESCE(students.class_name, '')) {$sortDir}"),
            'entry_year' => $query->orderByRaw('CASE WHEN students.entry_year IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('students.entry_year', $sortDir),
            'parent' => $query->orderByRaw('CASE WHEN students.student_parent_id IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy(
                    StudentParent::selectRaw("LOWER(COALESCE(NULLIF(father_name, ''), NULLIF(mother_name, ''), NULLIF(guardian_name, ''), ''))")
                        ->whereColumn('student_parents.id', 'students.student_parent_id')
                        ->limit(1),
                    $sortDir
                ),
            'status' => $query->orderByRaw(
                "CASE students.status "
                ."WHEN 'aktif' THEN 1 "
                ."WHEN 'lulus' THEN 2 "
                ."WHEN 'pindah' THEN 3 "
                ."WHEN 'nonaktif' THEN 4 "
                ."ELSE 5 END {$sortDir}"
            ),
            default => $query->orderByRaw("LOWER(students.name) {$sortDir}"),
        };

        $query->orderBy('students.id', 'desc');
    }

    private function activeFilterLabels(array $filters): array
    {
        $chips = [];

        if ($filters['q'] !== '') {
            $chips[] = 'Cari: "'.$filters['q'].'"';
        }
        if ($filters['nis'] !== '') {
            $chips[] = 'NIS/NISN: "'.$filters['nis'].'"';
        }
        if ($filters['name'] !== '') {
            $chips[] = 'Nama: "'.$filters['name'].'"';
        }
        if ($filters['gender'] !== '') {
            $chips[] = 'L/P: '.Student::GENDERS[$filters['gender']];
        }
        if ($filters['class_name'] !== '') {
            $chips[] = 'Kelas: "'.$filters['class_name'].'"';
        }
        if ($filters['entry_year'] > 0) {
            $chips[] = 'Tahun: '.$filters['entry_year'];
        }
        if ($filters['parent'] !== '') {
            $chips[] = 'Orang tua: "'.$filters['parent'].'"';
        }
        if ($filters['status'] !== '') {
            $chips[] = 'Status: '.Student::STATUSES[$filters['status']];
        }

        return $chips;
    }

    public function safeCell(mixed $value): string
    {
        $value = (string) $value;

        return $value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true) ? "'".$value : $value;
    }
}
