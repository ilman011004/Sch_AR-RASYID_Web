<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminContext;
use App\Support\TableQuery;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Satu pengendali untuk semua modul CRUD sederhana.
 * Definisi modul ada di config/admin.php. Semua data otomatis dibatasi ke sekolah aktif.
 * Tipe berkas: image (foto) dan video.
 */
class ResourceController extends Controller
{
    private const FILE_TYPES = ['image', 'video'];

    public function index(Request $request, string $resource)
    {
        $d = $this->definition($request, $resource);
        $userId = $request->user()->id;

        $fieldMap = collect($d['fields'])->keyBy('name');
        $columnMeta = [];
        foreach ($d['columns'] as $col => $label) {
            $field = $fieldMap->get($col);
            $fieldType = $field['type'] ?? null;

            if ($fieldType === 'select') {
                $columnMeta[$col] = [
                    'label' => $label,
                    'kind' => 'select',
                    'sortType' => 'text',
                    'options' => $field['options'] ?? [],
                ];
            } elseif ($fieldType === 'number' || $col === 'sort') {
                $columnMeta[$col] = [
                    'label' => $label,
                    'kind' => 'number',
                    'sortType' => 'number',
                ];
            } elseif (in_array($fieldType, ['date', 'datetime'], true) || in_array($col, ['created_at', 'updated_at', 'published_at'], true)) {
                $columnMeta[$col] = [
                    'label' => $label,
                    'kind' => 'date',
                    'sortType' => 'date',
                ];
            } else {
                $columnMeta[$col] = [
                    'label' => $label,
                    'kind' => 'text',
                    'sortType' => 'text',
                ];
            }
        }

        $query = $d['model']::where('school_id', AdminContext::schoolId())
            ->when($this->ownOnly($request, $d), fn ($q) => $q->where('user_id', $userId));

        $totalAll = (clone $query)->count();

        $activeFilters = [];

        // Pencarian cepat lintas kolom teks
        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $searchable = [];
            foreach ($columnMeta as $col => $meta) {
                if (in_array($meta['kind'], ['text', 'select'], true)) {
                    $searchable[] = $col;
                }
            }
            foreach ($fieldMap as $name => $field) {
                if (($field['type'] ?? null) === 'text' && ! in_array($name, $searchable, true)) {
                    $searchable[] = $name;
                }
            }

            TableQuery::whereAnyLike($query, $searchable, $q);
            $activeFilters[] = 'Cari: "'.$q.'"';
        }

        // Filter per kolom langsung di tabel
        $colFilters = is_array($request->query('f')) ? $request->query('f') : [];
        $rangeMin = is_array($request->query('f_min')) ? $request->query('f_min') : [];
        $rangeMax = is_array($request->query('f_max')) ? $request->query('f_max') : [];

        $appliedFilters = [];
        $appliedMin = [];
        $appliedMax = [];

        foreach ($columnMeta as $col => $meta) {
            if ($meta['kind'] === 'select') {
                $val = is_string($colFilters[$col] ?? null) ? trim($colFilters[$col]) : '';
                if ($val !== '' && array_key_exists($val, $meta['options'])) {
                    $query->where($col, $val);
                    $appliedFilters[$col] = $val;
                    $activeFilters[] = $meta['label'].': '.$meta['options'][$val];
                }
            } elseif ($meta['kind'] === 'number') {
                $min = $rangeMin[$col] ?? null;
                $max = $rangeMax[$col] ?? null;
                $hasMin = TableQuery::isNumericInput($min);
                $hasMax = TableQuery::isNumericInput($max);

                if ($hasMin) {
                    $minInt = (int) $min;
                    $query->where($col, '>=', $minInt);
                    $appliedMin[$col] = (string) $minInt;
                }
                if ($hasMax) {
                    $maxInt = (int) $max;
                    $query->where($col, '<=', $maxInt);
                    $appliedMax[$col] = (string) $maxInt;
                }

                if ($hasMin && $hasMax) {
                    $activeFilters[] = $meta['label'].': '.$appliedMin[$col].' – '.$appliedMax[$col];
                } elseif ($hasMin) {
                    $activeFilters[] = $meta['label'].': ≥ '.$appliedMin[$col];
                } elseif ($hasMax) {
                    $activeFilters[] = $meta['label'].': ≤ '.$appliedMax[$col];
                }
            } elseif ($meta['kind'] === 'date') {
                $val = $colFilters[$col] ?? null;
                if (TableQuery::isDateInput($val)) {
                    $cleanDate = trim($val);
                    $query->whereDate($col, $cleanDate);
                    $appliedFilters[$col] = $cleanDate;
                    $activeFilters[] = $meta['label'].': '.date('d/m/Y', strtotime($cleanDate));
                }
            } else {
                $val = is_string($colFilters[$col] ?? null) ? trim($colFilters[$col]) : '';
                if ($val !== '') {
                    TableQuery::whereLike($query, $col, $val);
                    $appliedFilters[$col] = $val;
                    $activeFilters[] = $meta['label'].': "'.$val.'"';
                }
            }
        }

        // Pengurutan kolom (A–Z, Z–A, 0→9, 9→0, Terbaru, Terlama)
        [$sortCol, $sortDir, $isCustomSort] = TableQuery::resolveSort(
            $request,
            array_keys($d['columns']),
            $d['order'][0],
            $d['order'][1]
        );

        $sortMeta = $columnMeta[$sortCol] ?? null;
        if ($sortMeta && in_array($sortMeta['kind'], ['text', 'select'], true)) {
            $query->orderByRaw("LOWER({$sortCol}) {$sortDir}");
        } elseif ($sortCol === 'published_at') {
            $query->orderByRaw("CASE WHEN {$sortCol} IS NULL THEN 1 ELSE 0 END ASC")
                ->orderBy($sortCol, $sortDir);
        } else {
            $query->orderBy($sortCol, $sortDir);
        }

        $items = $query->orderBy('id', 'desc')->paginate(20)->withQueryString();

        $hasActiveFilters = $q !== '' || $activeFilters !== [] || $isCustomSort;

        return view('admin.resource.index', [
            'd' => $d,
            'resource' => $resource,
            'items' => $items,
            'totalAll' => $totalAll,
            'columnMeta' => $columnMeta,
            'q' => $q,
            'appliedFilters' => $appliedFilters,
            'appliedMin' => $appliedMin,
            'appliedMax' => $appliedMax,
            'activeSort' => $sortCol,
            'activeDir' => $sortDir,
            'isCustomSort' => $isCustomSort,
            'activeFilters' => $activeFilters,
            'hasActiveFilters' => $hasActiveFilters,
        ]);
    }

    public function create(Request $request, string $resource)
    {
        $d = $this->definition($request, $resource);

        return view('admin.resource.form', ['d' => $d, 'resource' => $resource, 'item' => null]);
    }

    public function store(Request $request, string $resource)
    {
        $d = $this->definition($request, $resource);
        $this->persist($request, $d, null);

        return redirect()->route('admin.resource.index', $resource)->with('status', 'Data berhasil ditambahkan.');
    }

    public function edit(Request $request, string $resource, int $id)
    {
        $d = $this->definition($request, $resource);
        $item = $this->find($request, $d, $id);

        return view('admin.resource.form', compact('d', 'resource', 'item'));
    }

    public function update(Request $request, string $resource, int $id)
    {
        $d = $this->definition($request, $resource);
        $this->persist($request, $d, $this->find($request, $d, $id));

        return redirect()->route('admin.resource.index', $resource)->with('status', 'Perubahan disimpan.');
    }

    public function destroy(Request $request, string $resource, int $id)
    {
        $d = $this->definition($request, $resource);
        $item = $this->find($request, $d, $id);

        foreach ($d['fields'] as $f) {
            if (in_array($f['type'], self::FILE_TYPES, true) && $item->{$f['name']}) {
                Storage::disk('public')->delete($item->{$f['name']});
            }
        }

        $item->delete();

        return redirect()->route('admin.resource.index', $resource)->with('status', 'Data dihapus.');
    }

    // ------------------------------------------------------------------

    private function definition(Request $request, string $resource): array
    {
        $d = config("admin.resources.$resource");

        abort_unless($d, 404);
        abort_unless(
            in_array($request->user()->role, $d['roles'], true),
            403,
            'Peran akun Anda ('.$request->user()->roleLabel().') tidak memiliki izin untuk mengelola '.$d['label'].'. Gunakan akun Admin Sekolah atau Super Admin.'
        );

        // Modul khusus yayasan: tidak ada untuk sekolah jenjang.
        if (($d['only'] ?? null) === 'foundation') {
            abort_unless(AdminContext::school()->isFoundation(), 404);
        }

        return $d;
    }

    private function ownOnly(Request $request, array $d): bool
    {
        return $request->user()->role === 'operator' && ! empty($d['own_only']);
    }

    private function find(Request $request, array $d, int $id): Model
    {
        $item = $d['model']::where('school_id', AdminContext::schoolId())->findOrFail($id);

        if ($this->ownOnly($request, $d) && $item->user_id !== $request->user()->id) {
            abort(403);
        }

        return $item;
    }

    private function rules(array $d, bool $creating): array
    {
        $rules = [];

        foreach ($d['fields'] as $f) {
            if ($f['type'] === 'image') {
                $required = $creating && ! empty($f['required_on_create']) ? 'required' : 'nullable';
                $rules[$f['name']] = $required.'|image|mimes:jpg,jpeg,png,webp|max:5120';
            } elseif ($f['type'] === 'video') {
                $rules[$f['name']] = 'nullable|file|mimetypes:video/mp4,video/webm|max:'.($f['max_kb'] ?? 51200);
            } else {
                $rules[$f['name']] = $f['rules'] ?? 'nullable';
            }
        }

        return $rules;
    }

    private function persist(Request $request, array $d, ?Model $item): Model
    {
        $labels = collect($d['fields'])->pluck('label', 'name')->all();
        $valid = $request->validate($this->rules($d, $item === null), [], $labels);

        $data = [];

        foreach ($d['fields'] as $f) {
            $name = $f['name'];

            if (in_array($f['type'], self::FILE_TYPES, true)) {
                if ($request->hasFile($name)) {
                    $data[$name] = $request->file($name)->store($d['dir'], 'public');

                    if ($item && $item->{$name}) {
                        Storage::disk('public')->delete($item->{$name});
                    }
                }
            } elseif ($f['type'] === 'checkbox') {
                $data[$name] = $request->boolean($name);
            } else {
                $data[$name] = $valid[$name] ?? ($f['default'] ?? null);
            }
        }

        $data['school_id'] = AdminContext::schoolId();

        if (method_exists($d['model'], 'adminPrepare')) {
            $data = $d['model']::adminPrepare($data, $request->user(), $item);
        }

        if ($item) {
            $item->update($data);

            return $item;
        }

        return $d['model']::create($data);
    }
}