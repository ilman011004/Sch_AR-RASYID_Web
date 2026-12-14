<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Support\TableQuery;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Hanya super admin (dijaga middleware di rute). Menambah/mengatur jenjang. */
class SchoolController extends Controller
{
    private const SORT_LABELS = [
        'name' => ['label' => 'Nama Sekolah', 'type' => 'text'],
        'level' => ['label' => 'Jenjang', 'type' => 'text'],
        'slug' => ['label' => 'Alamat Situs', 'type' => 'text'],
        'sort' => ['label' => 'Urutan', 'type' => 'number'],
        'is_active' => ['label' => 'Status', 'type' => 'bool'],
    ];

    public function index(Request $request)
    {
        $levels = config('school.levels');
        $query = School::jenjang();
        $totalAll = (clone $query)->count();

        $q = trim((string) $request->query('q', ''));
        $name = trim((string) $request->query('name', ''));
        $level = trim((string) $request->query('level', ''));
        $slug = trim((string) $request->query('slug', ''));
        $sortMinRaw = $request->query('sort_min');
        $sortMaxRaw = $request->query('sort_max');
        $isActive = trim((string) $request->query('is_active', ''));

        $sortMin = '';
        $sortMax = '';
        $activeFilters = [];

        if ($q !== '') {
            TableQuery::whereAnyLike($query, ['name', 'slug'], $q);
            $activeFilters[] = 'Cari: "'.$q.'"';
        }
        if ($name !== '') {
            TableQuery::whereLike($query, 'name', $name);
            $activeFilters[] = 'Nama: "'.$name.'"';
        }
        if ($level !== '' && array_key_exists($level, $levels)) {
            $query->where('level', $level);
            $activeFilters[] = 'Jenjang: '.$levels[$level];
        } else {
            $level = '';
        }
        if ($slug !== '') {
            TableQuery::whereLike($query, 'slug', $slug);
            $activeFilters[] = 'Alamat: "'.$slug.'"';
        }
        if (TableQuery::isNumericInput($sortMinRaw)) {
            $minInt = (int) $sortMinRaw;
            $query->where('sort', '>=', $minInt);
            $sortMin = (string) $minInt;
        }
        if (TableQuery::isNumericInput($sortMaxRaw)) {
            $maxInt = (int) $sortMaxRaw;
            $query->where('sort', '<=', $maxInt);
            $sortMax = (string) $maxInt;
        }
        if ($sortMin !== '' && $sortMax !== '') {
            $activeFilters[] = 'Urutan: '.$sortMin.' – '.$sortMax;
        } elseif ($sortMin !== '') {
            $activeFilters[] = 'Urutan: ≥ '.$sortMin;
        } elseif ($sortMax !== '') {
            $activeFilters[] = 'Urutan: ≤ '.$sortMax;
        }

        if ($isActive === '1') {
            $query->where('is_active', true);
            $activeFilters[] = 'Status: Aktif';
        } elseif ($isActive === '0') {
            $query->where('is_active', false);
            $activeFilters[] = 'Status: Nonaktif';
        } else {
            $isActive = '';
        }

        [$sortCol, $sortDir, $isCustomSort] = TableQuery::resolveSort(
            $request,
            array_keys(self::SORT_LABELS),
            'sort',
            'asc'
        );

        match ($sortCol) {
            'name' => $query->orderByRaw("LOWER(name) {$sortDir}"),
            'level' => $query->orderByRaw("LOWER(level) {$sortDir}"),
            'slug' => $query->orderByRaw("LOWER(slug) {$sortDir}"),
            'is_active' => $query->orderBy('is_active', $sortDir),
            default => $query->orderBy('sort', $sortDir),
        };

        $schools = $query->orderBy('id')->get();
        $hasActiveFilters = $activeFilters !== [] || $isCustomSort;

        return view('admin.schools.index', [
            'schools' => $schools,
            'totalAll' => $totalAll,
            'levels' => $levels,
            'filters' => compact('q', 'name', 'level', 'slug', 'sortMin', 'sortMax', 'isActive'),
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
        return view('admin.schools.form', ['school' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, null);

        School::create($data + [
            'head_title' => config('school.head_titles.'.$data['level'], 'Kepala Sekolah'),
            'foundation_name' => config('school.foundation_name'),
        ]);

        return redirect()->route('admin.schools.index')->with('status', 'Sekolah ditambahkan.');
    }

    public function edit(School $managed)
    {
        abort_if($managed->isFoundation(), 404);

        return view('admin.schools.form', ['school' => $managed]);
    }

    public function update(Request $request, School $managed)
    {
        abort_if($managed->isFoundation(), 404);

        $managed->update($this->validated($request, $managed));

        return redirect()->route('admin.schools.index')->with('status', 'Sekolah diperbarui.');
    }

    private function validated(Request $request, ?School $school): array
    {
        $valid = $request->validate([
            'name' => 'required|string|max:150',
            'slug' => [
                'required', 'alpha_dash:ascii', 'lowercase', 'max:30',
                Rule::notIn(config('school.reserved_slugs')),
                Rule::unique('schools', 'slug')->ignore($school?->id),
            ],
            'level' => ['required', Rule::in(array_keys(config('school.levels')))],
            'sort' => 'nullable|integer|min:0|max:999',
            'is_active' => 'boolean',
        ], [], ['name' => 'nama', 'slug' => 'alamat singkat (slug)', 'level' => 'jenjang']);

        return [
            'name' => $valid['name'],
            'slug' => $valid['slug'],
            'level' => $valid['level'],
            'sort' => (int) ($valid['sort'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}