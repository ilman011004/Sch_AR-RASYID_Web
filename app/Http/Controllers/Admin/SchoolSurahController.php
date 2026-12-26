<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolSurah;
use App\Support\AdminContext;
use App\Support\DefaultSmpSurahs;
use App\Support\TableQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SchoolSurahController extends Controller
{
    private const SORT_LABELS = [
        'grade' => ['label' => 'Kelas', 'type' => 'text'],
        'semester' => ['label' => 'Semester', 'type' => 'text'],
        'surah_number' => ['label' => 'No. Surah', 'type' => 'number'],
        'name' => ['label' => 'Nama Surah', 'type' => 'text'],
        'juz' => ['label' => 'Juz', 'type' => 'text'],
        'ayat_count' => ['label' => 'Ayat', 'type' => 'number'],
        'sort' => ['label' => 'Urutan', 'type' => 'number'],
    ];

    public function index(Request $request)
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $school = AdminContext::school();
        $totalAll = SchoolSurah::where('school_id', $school->id)->count();

        [$sortCol, $sortDir, $isCustomSort] = TableQuery::resolveSort(
            $request,
            array_keys(self::SORT_LABELS),
            'sort',
            'asc'
        );

        $filters = $this->extractFilters($request);
        $query = $this->filteredQuery($school->id, $filters);
        $this->applySort($query, $sortCol, $sortDir, $isCustomSort);

        $items = $query->paginate(25)->withQueryString();
        $activeFilters = $this->activeFilterLabels($filters);
        $hasActiveFilters = $activeFilters !== [] || $isCustomSort;

        $grades = SchoolSurah::where('school_id', $school->id)
            ->select('grade')
            ->distinct()
            ->pluck('grade')
            ->sortBy(fn (string $v) => $this->gradeRank($v))
            ->values();

        $semesters = SchoolSurah::where('school_id', $school->id)
            ->select('semester')
            ->distinct()
            ->pluck('semester')
            ->sortBy(fn (string $v) => $this->semesterRank($v))
            ->values();

        $juzList = SchoolSurah::where('school_id', $school->id)
            ->whereNotNull('juz')
            ->where('juz', '!=', '')
            ->select('juz')
            ->distinct()
            ->pluck('juz')
            ->sortBy(fn (string $v) => mb_strtolower($v))
            ->values();

        $isSmp = strtolower((string) $school->level) === 'smp' || strtolower((string) $school->slug) === 'smp';

        return view('admin.surahs.index', [
            'school' => $school,
            'items' => $items,
            'totalAll' => $totalAll,
            'grades' => $grades,
            'semesters' => $semesters,
            'juzList' => $juzList,
            'isSmp' => $isSmp,
            'defaultSmpCount' => count(DefaultSmpSurahs::all()),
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
        $nextSortByGroup = $this->nextSortByGroup($school->id);
        $defaultGrade = trim((string) $request->query('grade', ''));
        $defaultSemester = trim((string) $request->query('semester', ''));
        $groupKey = $this->groupKey($defaultGrade, $defaultSemester);
        $nextSort = ($defaultGrade !== '' && $defaultSemester !== '')
            ? ($nextSortByGroup[$groupKey] ?? 1)
            : 1;

        return view('admin.surahs.form', [
            'school' => $school,
            'surah' => null,
            'defaultGrade' => $defaultGrade,
            'defaultSemester' => $defaultSemester,
            'nextSort' => $nextSort,
            'nextSortByGroup' => $nextSortByGroup,
            'gradeSuggestions' => $this->gradeSuggestions($school->id, $school->level),
            'semesterSuggestions' => $this->semesterSuggestions($school->id),
            'juzSuggestions' => $this->juzSuggestions($school->id),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $schoolId = AdminContext::schoolId();
        $data = $this->validated($request, $schoolId);
        $data['school_id'] = $schoolId;

        SchoolSurah::create($data);

        return redirect()->route('admin.surahs.index')->with('status', 'Target hafalan surah berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $school = AdminContext::school();
        $surah = $this->findForSchool($school->id, $id);

        return view('admin.surahs.form', [
            'school' => $school,
            'surah' => $surah,
            'defaultGrade' => '',
            'defaultSemester' => '',
            'nextSort' => $surah->sort,
            'nextSortByGroup' => $this->nextSortByGroup($school->id),
            'gradeSuggestions' => $this->gradeSuggestions($school->id, $school->level),
            'semesterSuggestions' => $this->semesterSuggestions($school->id),
            'juzSuggestions' => $this->juzSuggestions($school->id),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $schoolId = AdminContext::schoolId();
        $surah = $this->findForSchool($schoolId, $id);
        $surah->update($this->validated($request, $schoolId, $surah->sort));

        return redirect()->route('admin.surahs.index')->with('status', 'Perubahan target hafalan surah disimpan.');
    }

    public function destroy(int $id): RedirectResponse
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $this->findForSchool(AdminContext::schoolId(), $id)->delete();

        return redirect()->route('admin.surahs.index')->with('status', 'Target hafalan surah dihapus.');
    }

    /** Muat ulang data bawaan Hafalan Surah SMP bila jenjang ini masih kosong. */
    public function loadTemplate(): RedirectResponse
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $inserted = DefaultSmpSurahs::seedForSchool(AdminContext::schoolId());

        return redirect()->route('admin.surahs.index')->with(
            'status',
            $inserted > 0
                ? "{$inserted} surah target hafalan bawaan SMP berhasil dimuat beserta teks ayat Arab."
                : 'Jenjang ini sudah memiliki data hafalan surah.'
        );
    }

    /** Unduh CSV target hafalan surah mengikuti filter dan urutan aktif. */
    public function export(Request $request)
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $school = AdminContext::school();
        [$sortCol, $sortDir, $isCustomSort] = TableQuery::resolveSort($request, array_keys(self::SORT_LABELS), 'sort', 'asc');
        $filters = $this->extractFilters($request);

        $query = $this->filteredQuery($school->id, $filters);
        $this->applySort($query, $sortCol, $sortDir, $isCustomSort);
        $rows = $query->get();

        $headers = ['Urutan', 'Kelas', 'Semester', 'No. Surah', 'Nama Surah', 'Nama Arab', 'Arti', 'Juz', 'Jumlah Ayat', 'Catatan'];
        $filename = 'hafalan-surah-'.$school->slug.'-'.now()->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($rows, $headers) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers);

            foreach ($rows as $s) {
                $line = [
                    $s->sort,
                    $s->grade,
                    $s->semester,
                    $s->surah_number,
                    $s->name,
                    $s->arabic_name ?? '',
                    $s->meaning ?? '',
                    $s->juz ?? '',
                    $s->ayat_count ?? '',
                    $s->notes ?? '',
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
                ->with('status', 'Hafalan Surah hanya berlaku untuk jenjang pendidikan (PAUD, SD, SMP, SMA). Pilih jenjang di sidebar terlebih dahulu.');
        }

        return null;
    }

    private function findForSchool(int $schoolId, int $id): SchoolSurah
    {
        return SchoolSurah::where('school_id', $schoolId)->findOrFail($id);
    }

    private function validated(Request $request, int $schoolId, ?int $fallbackSort = null): array
    {
        $valid = $request->validate([
            'grade' => 'required|string|max:60',
            'semester' => 'required|string|max:40',
            'surah_number' => 'required|integer|min:1|max:114',
            'name' => 'required|string|max:120',
            'arabic_name' => 'nullable|string|max:120',
            'meaning' => 'nullable|string|max:180',
            'juz' => 'nullable|string|max:30',
            'ayat_count' => 'nullable|integer|min:1|max:300',
            'verses_text' => 'nullable|string|max:60000',
            'notes' => 'nullable|string|max:1000',
            'sort' => 'nullable|integer|min:0|max:9999',
        ], [], [
            'grade' => 'kelas',
            'semester' => 'semester',
            'surah_number' => 'nomor surah',
            'name' => 'nama surah',
            'arabic_name' => 'nama Arab',
            'meaning' => 'arti surah',
            'juz' => 'juz',
            'ayat_count' => 'jumlah ayat',
            'verses_text' => 'teks ayat',
            'notes' => 'catatan',
            'sort' => 'urutan',
        ]);

        $grade = trim($valid['grade']);
        $semester = trim($valid['semester']);
        $hasSort = array_key_exists('sort', $valid) && $valid['sort'] !== null && $valid['sort'] !== '';

        $verses = trim((string) ($valid['verses_text'] ?? ''));

        return [
            'grade' => $grade,
            'semester' => $semester,
            'surah_number' => (int) $valid['surah_number'],
            'name' => trim($valid['name']),
            'arabic_name' => trim((string) ($valid['arabic_name'] ?? '')) ?: null,
            'meaning' => trim((string) ($valid['meaning'] ?? '')) ?: null,
            'juz' => trim((string) ($valid['juz'] ?? '')) ?: null,
            'ayat_count' => ($valid['ayat_count'] ?? null) !== null && $valid['ayat_count'] !== ''
                ? (int) $valid['ayat_count']
                : null,
            'verses_text' => $verses !== '' ? $verses : null,
            'notes' => trim((string) ($valid['notes'] ?? '')) ?: null,
            'sort' => $hasSort
                ? (int) $valid['sort']
                : ($fallbackSort ?? $this->nextSortForGroup($schoolId, $grade, $semester)),
        ];
    }

    private function groupKey(string $grade, string $semester): string
    {
        return mb_strtolower(trim($grade)).'|'.mb_strtolower(trim($semester));
    }

    /** @return array<string, int> */
    private function nextSortByGroup(int $schoolId): array
    {
        $map = [];
        $rows = SchoolSurah::where('school_id', $schoolId)
            ->selectRaw('grade, semester, MAX(sort) as max_sort')
            ->groupBy('grade', 'semester')
            ->get();

        foreach ($rows as $row) {
            $key = $this->groupKey((string) $row->grade, (string) $row->semester);
            $candidate = (int) $row->max_sort + 1;
            $map[$key] = max($map[$key] ?? 1, $candidate);
        }

        return $map;
    }

    private function nextSortForGroup(int $schoolId, string $grade, string $semester): int
    {
        $map = $this->nextSortByGroup($schoolId);

        return $map[$this->groupKey($grade, $semester)] ?? 1;
    }

    private function gradeSuggestions(int $schoolId, ?string $level): array
    {
        $existing = SchoolSurah::where('school_id', $schoolId)
            ->select('grade')
            ->distinct()
            ->pluck('grade')
            ->all();

        return array_values(array_unique(array_merge(SchoolSurah::defaultGradesForLevel($level), $existing)));
    }

    private function semesterSuggestions(int $schoolId): array
    {
        $existing = SchoolSurah::where('school_id', $schoolId)
            ->select('semester')
            ->distinct()
            ->pluck('semester')
            ->all();

        return array_values(array_unique(array_merge(SchoolSurah::DEFAULT_SEMESTERS, $existing)));
    }

    private function juzSuggestions(int $schoolId): array
    {
        $existing = SchoolSurah::where('school_id', $schoolId)
            ->whereNotNull('juz')
            ->where('juz', '!=', '')
            ->select('juz')
            ->distinct()
            ->pluck('juz')
            ->all();

        return array_values(array_unique(array_merge(SchoolSurah::DEFAULT_JUZ, $existing)));
    }

    private function gradeRank(string $grade): string
    {
        $map = [
            'kb' => '01', 'paud' => '02', 'kelompok a' => '03', 'tk a' => '04',
            'kelompok b' => '05', 'tk b' => '06',
            'kelas i' => '11', 'kelas 1' => '11', 'kelas ii' => '12', 'kelas 2' => '12',
            'kelas iii' => '13', 'kelas 3' => '13', 'kelas iv' => '14', 'kelas 4' => '14',
            'kelas v' => '15', 'kelas 5' => '15', 'kelas vi' => '16', 'kelas 6' => '16',
            'kelas vii' => '17', 'kelas 7' => '17', 'kelas viii' => '18', 'kelas 8' => '18',
            'kelas ix' => '19', 'kelas 9' => '19', 'kelas x' => '20', 'kelas 10' => '20',
            'kelas xi' => '21', 'kelas 11' => '21', 'kelas xii' => '22', 'kelas 12' => '22',
        ];

        $low = mb_strtolower(trim($grade));

        return ($map[$low] ?? '99').'_'.$low;
    }

    private function semesterRank(string $semester): string
    {
        $low = mb_strtolower(trim($semester));

        return match ($low) {
            'semester ganjil', 'ganjil', 'semester 1' => '1_'.$low,
            'semester genap', 'genap', 'semester 2' => '2_'.$low,
            default => '9_'.$low,
        };
    }

    private function extractFilters(Request $request): array
    {
        $numMinRaw = $request->query('num_min');
        $numMaxRaw = $request->query('num_max');
        $sortMinRaw = $request->query('sort_min');
        $sortMaxRaw = $request->query('sort_max');

        return [
            'q' => trim((string) $request->query('q', '')),
            'grade' => trim((string) $request->query('grade', '')),
            'semester' => trim((string) $request->query('semester', '')),
            'juz' => trim((string) $request->query('juz', '')),
            'name' => trim((string) $request->query('name', '')),
            'num_min' => TableQuery::isNumericInput($numMinRaw) ? (string) (int) $numMinRaw : '',
            'num_max' => TableQuery::isNumericInput($numMaxRaw) ? (string) (int) $numMaxRaw : '',
            'sort_min' => TableQuery::isNumericInput($sortMinRaw) ? (string) (int) $sortMinRaw : '',
            'sort_max' => TableQuery::isNumericInput($sortMaxRaw) ? (string) (int) $sortMaxRaw : '',
        ];
    }

    private function filteredQuery(int $schoolId, array $filters): Builder
    {
        $query = SchoolSurah::where('school_id', $schoolId);

        if ($filters['q'] !== '') {
            TableQuery::whereAnyLike($query, ['grade', 'semester', 'name', 'arabic_name', 'meaning', 'juz', 'notes'], $filters['q']);
        }
        if ($filters['grade'] !== '') {
            $query->where('grade', $filters['grade']);
        }
        if ($filters['semester'] !== '') {
            $query->where('semester', $filters['semester']);
        }
        if ($filters['juz'] !== '') {
            $query->where('juz', $filters['juz']);
        }
        if ($filters['name'] !== '') {
            TableQuery::whereAnyLike($query, ['name', 'meaning', 'arabic_name'], $filters['name']);
        }
        if ($filters['num_min'] !== '') {
            $query->where('surah_number', '>=', (int) $filters['num_min']);
        }
        if ($filters['num_max'] !== '') {
            $query->where('surah_number', '<=', (int) $filters['num_max']);
        }
        if ($filters['sort_min'] !== '') {
            $query->where('sort', '>=', (int) $filters['sort_min']);
        }
        if ($filters['sort_max'] !== '') {
            $query->where('sort', '<=', (int) $filters['sort_max']);
        }

        return $query;
    }

    private function applySort(Builder $query, string $sortCol, string $sortDir, bool $isCustomSort = true): void
    {
        if (! $isCustomSort) {
            $query->orderByDefault();

            return;
        }

        match ($sortCol) {
            'grade' => $query->orderByRaw(SchoolSurah::gradeOrderSql()." {$sortDir}")
                ->orderByRaw(SchoolSurah::semesterOrderSql())
                ->orderBy('sort'),
            'semester' => $query->orderByRaw(SchoolSurah::semesterOrderSql()." {$sortDir}")
                ->orderByRaw(SchoolSurah::gradeOrderSql())
                ->orderBy('sort'),
            'surah_number' => $query->orderBy('surah_number', $sortDir),
            'name' => $query->orderByRaw("LOWER(name) {$sortDir}"),
            'juz' => $query->orderByRaw("LOWER(COALESCE(juz, '')) {$sortDir}")->orderBy('surah_number'),
            'ayat_count' => $query->orderByRaw('CASE WHEN ayat_count IS NULL THEN 1 ELSE 0 END')->orderBy('ayat_count', $sortDir),
            default => $query->orderBy('sort', $sortDir)->orderByRaw(SchoolSurah::gradeOrderSql()),
        };

        $query->orderBy('id', 'asc');
    }

    private function activeFilterLabels(array $filters): array
    {
        $chips = [];

        if ($filters['q'] !== '') {
            $chips[] = 'Cari: "'.$filters['q'].'"';
        }
        if ($filters['grade'] !== '') {
            $chips[] = 'Kelas: '.$filters['grade'];
        }
        if ($filters['semester'] !== '') {
            $chips[] = 'Semester: '.$filters['semester'];
        }
        if ($filters['juz'] !== '') {
            $chips[] = 'Juz: '.$filters['juz'];
        }
        if ($filters['name'] !== '') {
            $chips[] = 'Surah: "'.$filters['name'].'"';
        }
        if ($filters['num_min'] !== '' && $filters['num_max'] !== '') {
            $chips[] = 'Q.S.: '.$filters['num_min'].' – '.$filters['num_max'];
        } elseif ($filters['num_min'] !== '') {
            $chips[] = 'Q.S.: ≥ '.$filters['num_min'];
        } elseif ($filters['num_max'] !== '') {
            $chips[] = 'Q.S.: ≤ '.$filters['num_max'];
        }
        if ($filters['sort_min'] !== '' && $filters['sort_max'] !== '') {
            $chips[] = 'Urutan: '.$filters['sort_min'].' – '.$filters['sort_max'];
        } elseif ($filters['sort_min'] !== '') {
            $chips[] = 'Urutan: ≥ '.$filters['sort_min'];
        } elseif ($filters['sort_max'] !== '') {
            $chips[] = 'Urutan: ≤ '.$filters['sort_max'];
        }

        return $chips;
    }

    public function safeCell(mixed $value): string
    {
        $value = (string) $value;

        return $value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true) ? "'".$value : $value;
    }
}
