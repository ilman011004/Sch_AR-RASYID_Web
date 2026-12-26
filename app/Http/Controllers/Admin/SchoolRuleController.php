<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolRule;
use App\Support\AdminContext;
use App\Support\DefaultSchoolRules;
use App\Support\TableQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SchoolRuleController extends Controller
{
    private const SORT_LABELS = [
        'component' => ['label' => 'Komponen', 'type' => 'text'],
        'category' => ['label' => 'Sub-kategori', 'type' => 'text'],
        'violation' => ['label' => 'Pelanggaran', 'type' => 'text'],
        'score' => ['label' => 'Skor', 'type' => 'number'],
        'sanction' => ['label' => 'Sanksi', 'type' => 'text'],
        'sort' => ['label' => 'Urutan', 'type' => 'number'],
    ];

    public function index(Request $request)
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $school = AdminContext::school();
        $totalAll = SchoolRule::where('school_id', $school->id)->count();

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

        $components = SchoolRule::where('school_id', $school->id)
            ->select('component')
            ->distinct()
            ->pluck('component')
            ->sortBy(fn (string $v) => mb_strtolower($v))
            ->values();

        $isSmp = strtolower((string) $school->level) === 'smp' || strtolower((string) $school->slug) === 'smp';

        return view('admin.rules.index', [
            'school' => $school,
            'items' => $items,
            'totalAll' => $totalAll,
            'components' => $components,
            'isSmp' => $isSmp,
            'defaultCount' => count(DefaultSchoolRules::all()),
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
        $nextSortByComponent = $this->nextSortByComponent($school->id);
        $defaultComponent = trim((string) $request->query('component', ''));
        $nextSort = $defaultComponent !== ''
            ? ($nextSortByComponent[mb_strtolower($defaultComponent)] ?? 1)
            : 1;

        return view('admin.rules.form', [
            'school' => $school,
            'rule' => null,
            'defaultComponent' => $defaultComponent,
            'nextSort' => $nextSort,
            'nextSortByComponent' => $nextSortByComponent,
            'componentSuggestions' => $this->componentSuggestions($school->id),
            'categorySuggestions' => $this->categorySuggestions($school->id),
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

        SchoolRule::create($data);

        return redirect()->route('admin.rules.index')->with('status', 'Aturan tata tertib berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $school = AdminContext::school();
        $rule = $this->findForSchool($school->id, $id);

        return view('admin.rules.form', [
            'school' => $school,
            'rule' => $rule,
            'defaultComponent' => '',
            'nextSort' => $rule->sort,
            'nextSortByComponent' => $this->nextSortByComponent($school->id),
            'componentSuggestions' => $this->componentSuggestions($school->id),
            'categorySuggestions' => $this->categorySuggestions($school->id),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $schoolId = AdminContext::schoolId();
        $rule = $this->findForSchool($schoolId, $id);
        $rule->update($this->validated($request, $schoolId, $rule->sort));

        return redirect()->route('admin.rules.index')->with('status', 'Perubahan tata tertib disimpan.');
    }

    public function destroy(int $id): RedirectResponse
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $this->findForSchool(AdminContext::schoolId(), $id)->delete();

        return redirect()->route('admin.rules.index')->with('status', 'Aturan tata tertib dihapus.');
    }

    /** Muat ulang template bawaan Tata Tertib jika jenjang ini belum memiliki data aturan. */
    public function loadTemplate(): RedirectResponse
    {
        if ($redirect = $this->ensureJenjang()) {
            return $redirect;
        }

        $inserted = DefaultSchoolRules::seedForSchool(AdminContext::schoolId());

        return redirect()->route('admin.rules.index')->with(
            'status',
            $inserted > 0
                ? "{$inserted} aturan tata tertib bawaan berhasil dimuat. Silakan sesuaikan bila diperlukan."
                : 'Jenjang ini sudah memiliki data tata tertib.'
        );
    }

    /** Unduh CSV Tata Tertib mengikuti filter dan urutan aktif. */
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

        $headers = ['Urutan', 'Komponen', 'Sub-kategori', 'Pelanggaran', 'Skor', 'Sanksi'];
        $filename = 'tata-tertib-'.$school->slug.'-'.now()->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($rows, $headers) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers);

            foreach ($rows as $r) {
                $line = [
                    $r->sort,
                    $r->component,
                    $r->category,
                    $r->violation,
                    $r->score,
                    $r->sanction,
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
                ->with('status', 'Tata tertib hanya berlaku untuk jenjang pendidikan (PAUD, SD, SMP, SMA). Pilih jenjang di sidebar terlebih dahulu.');
        }

        return null;
    }

    private function findForSchool(int $schoolId, int $id): SchoolRule
    {
        return SchoolRule::where('school_id', $schoolId)->findOrFail($id);
    }

    private function validated(Request $request, int $schoolId, ?int $fallbackSort = null): array
    {
        $valid = $request->validate([
            'component' => 'required|string|max:100',
            'category' => 'required|string|max:150',
            'violation' => 'required|string|max:1000',
            'score' => 'required|integer|min:0|max:1000',
            'sanction' => 'required|string|max:1000',
            'sort' => 'nullable|integer|min:0|max:9999',
        ], [], [
            'component' => 'komponen',
            'category' => 'sub-kategori',
            'violation' => 'pelanggaran',
            'score' => 'skor',
            'sanction' => 'sanksi',
            'sort' => 'urutan',
        ]);

        $component = trim($valid['component']);
        $hasSort = array_key_exists('sort', $valid) && $valid['sort'] !== null && $valid['sort'] !== '';

        return [
            'component' => $component,
            'category' => trim($valid['category']),
            'violation' => trim($valid['violation']),
            'score' => (int) $valid['score'],
            'sanction' => trim($valid['sanction']),
            'sort' => $hasSort
                ? (int) $valid['sort']
                : ($fallbackSort ?? $this->nextSortForComponent($schoolId, $component)),
        ];
    }

    /** @return array<string, int> Peta lowercase komponen => nomor urutan berikutnya (mulai 1 per komponen). */
    private function nextSortByComponent(int $schoolId): array
    {
        $map = [];
        $rows = SchoolRule::where('school_id', $schoolId)
            ->selectRaw('component, MAX(sort) as max_sort')
            ->groupBy('component')
            ->get();

        foreach ($rows as $row) {
            $key = mb_strtolower((string) $row->component);
            $candidate = (int) $row->max_sort + 1;
            $map[$key] = max($map[$key] ?? 1, $candidate);
        }

        return $map;
    }

    private function nextSortForComponent(int $schoolId, string $component): int
    {
        $map = $this->nextSortByComponent($schoolId);

        return $map[mb_strtolower($component)] ?? 1;
    }

    private function componentSuggestions(int $schoolId): array
    {
        $existing = SchoolRule::where('school_id', $schoolId)
            ->select('component')
            ->distinct()
            ->pluck('component')
            ->all();

        return array_values(array_unique(array_merge(SchoolRule::DEFAULT_COMPONENTS, $existing)));
    }

    private function categorySuggestions(int $schoolId): array
    {
        return SchoolRule::where('school_id', $schoolId)
            ->select('category')
            ->distinct()
            ->pluck('category')
            ->sortBy(fn (string $v) => mb_strtolower($v))
            ->values()
            ->all();
    }

    private function extractFilters(Request $request): array
    {
        $scoreMinRaw = $request->query('score_min');
        $scoreMaxRaw = $request->query('score_max');
        $sortMinRaw = $request->query('sort_min');
        $sortMaxRaw = $request->query('sort_max');

        return [
            'q' => trim((string) $request->query('q', '')),
            'component' => trim((string) $request->query('component', '')),
            'category' => trim((string) $request->query('category', '')),
            'violation' => trim((string) $request->query('violation', '')),
            'sanction' => trim((string) $request->query('sanction', '')),
            'score_min' => TableQuery::isNumericInput($scoreMinRaw) ? (string) (int) $scoreMinRaw : '',
            'score_max' => TableQuery::isNumericInput($scoreMaxRaw) ? (string) (int) $scoreMaxRaw : '',
            'sort_min' => TableQuery::isNumericInput($sortMinRaw) ? (string) (int) $sortMinRaw : '',
            'sort_max' => TableQuery::isNumericInput($sortMaxRaw) ? (string) (int) $sortMaxRaw : '',
        ];
    }

    private function filteredQuery(int $schoolId, array $filters): Builder
    {
        $query = SchoolRule::where('school_id', $schoolId);

        if ($filters['q'] !== '') {
            TableQuery::whereAnyLike($query, ['component', 'category', 'violation', 'sanction'], $filters['q']);
        }
        if ($filters['component'] !== '') {
            $query->where('component', $filters['component']);
        }
        if ($filters['category'] !== '') {
            TableQuery::whereLike($query, 'category', $filters['category']);
        }
        if ($filters['violation'] !== '') {
            TableQuery::whereLike($query, 'violation', $filters['violation']);
        }
        if ($filters['sanction'] !== '') {
            TableQuery::whereLike($query, 'sanction', $filters['sanction']);
        }
        if ($filters['score_min'] !== '') {
            $query->where('score', '>=', (int) $filters['score_min']);
        }
        if ($filters['score_max'] !== '') {
            $query->where('score', '<=', (int) $filters['score_max']);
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
            'component' => $query->orderByRaw("LOWER(component) {$sortDir}")->orderBy('sort'),
            'category' => $query->orderByRaw("LOWER(category) {$sortDir}")->orderBy('sort'),
            'violation' => $query->orderByRaw("LOWER(violation) {$sortDir}"),
            'sanction' => $query->orderByRaw("LOWER(sanction) {$sortDir}"),
            'score' => $query->orderBy('score', $sortDir),
            default => $query->orderBy('sort', $sortDir)->orderByRaw(SchoolRule::componentOrderSql()),
        };

        $query->orderBy('id', 'asc');
    }

    private function activeFilterLabels(array $filters): array
    {
        $chips = [];

        if ($filters['q'] !== '') {
            $chips[] = 'Cari: "'.$filters['q'].'"';
        }
        if ($filters['component'] !== '') {
            $chips[] = 'Komponen: '.$filters['component'];
        }
        if ($filters['category'] !== '') {
            $chips[] = 'Sub-kategori: "'.$filters['category'].'"';
        }
        if ($filters['violation'] !== '') {
            $chips[] = 'Pelanggaran: "'.$filters['violation'].'"';
        }
        if ($filters['score_min'] !== '' && $filters['score_max'] !== '') {
            $chips[] = 'Skor: '.$filters['score_min'].' – '.$filters['score_max'];
        } elseif ($filters['score_min'] !== '') {
            $chips[] = 'Skor: ≥ '.$filters['score_min'];
        } elseif ($filters['score_max'] !== '') {
            $chips[] = 'Skor: ≤ '.$filters['score_max'];
        }
        if ($filters['sanction'] !== '') {
            $chips[] = 'Sanksi: "'.$filters['sanction'].'"';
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
