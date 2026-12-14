<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Helper bersama untuk pengurutan (sorting) dan filter per kolom
 * pada tabel-tabel di panel admin. Kompatibel dengan PostgreSQL, MySQL, dan SQLite.
 */
class TableQuery
{
    /** Pola LIKE aman (escape !, %, _) dan huruf kecil agar pencarian tidak peka huruf besar/kecil. */
    public static function likePattern(string $value): string
    {
        $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_strtolower(trim($value)));

        return '%'.$escaped.'%';
    }

    /** Filter teks tidak peka huruf besar/kecil pada satu kolom yang sudah masuk daftar putih. */
    public static function whereLike(Builder $query, string $column, string $value): void
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            return;
        }

        $query->whereRaw("LOWER({$column}) LIKE ? ESCAPE '!'", [self::likePattern($trimmed)]);
    }

    /** Filter teks lintas beberapa kolom (pencarian cepat global). */
    public static function whereAnyLike(Builder $query, array $columns, string $value): void
    {
        $trimmed = trim($value);
        if ($trimmed === '' || $columns === []) {
            return;
        }

        $pattern = self::likePattern($trimmed);

        $query->where(function (Builder $w) use ($columns, $pattern) {
            foreach ($columns as $i => $col) {
                $method = $i === 0 ? 'whereRaw' : 'orWhereRaw';
                $w->{$method}("LOWER({$col}) LIKE ? ESCAPE '!'", [$pattern]);
            }
        });
    }

    /**
     * Tentukan kolom dan arah urutan aktif dari query string (?sort=...&dir=...).
     *
     * @param  list<string>  $allowed
     * @return array{0: string, 1: 'asc'|'desc', 2: bool} [kolom, arah, apakah_kustom]
     */
    public static function resolveSort(
        Request $request,
        array $allowed,
        string $defaultCol,
        string $defaultDir = 'asc',
    ): array {
        $reqSort = (string) $request->query('sort', '');
        $reqDir = strtolower((string) $request->query('dir', ''));

        if ($reqSort !== '' && in_array($reqSort, $allowed, true)) {
            $dir = in_array($reqDir, ['asc', 'desc'], true) ? $reqDir : 'asc';
            $isCustom = $reqSort !== $defaultCol || $dir !== $defaultDir;

            return [$reqSort, $dir, $isCustom];
        }

        return [$defaultCol, $defaultDir === 'desc' ? 'desc' : 'asc', false];
    }

    /** URL untuk klik header kolom: mempertahankan seluruh filter aktif dan mereset nomor halaman. */
    public static function sortUrl(
        Request $request,
        string $column,
        string $activeCol,
        string $activeDir,
        string $defaultFirstDir = 'asc',
    ): string {
        $params = $request->except(['page']);
        $nextDir = $activeCol === $column
            ? ($activeDir === 'asc' ? 'desc' : 'asc')
            : $defaultFirstDir;

        $params['sort'] = $column;
        $params['dir'] = $nextDir;

        $qs = http_build_query($params);

        return $request->url().($qs !== '' ? '?'.$qs : '');
    }

    /** Label singkat arah urutan untuk ditampilkan pada header tabel. */
    public static function directionBadge(string $type, string $dir): string
    {
        return match ($type) {
            'number', 'code' => $dir === 'asc' ? '0→9' : '9→0',
            'date' => $dir === 'asc' ? 'Terlama' : 'Terbaru',
            'stage' => $dir === 'asc' ? '1→4' : '4→1',
            'docs' => $dir === 'desc' ? 'Lengkap dulu' : 'Kurang dulu',
            'bool' => $dir === 'desc' ? 'Aktif dulu' : 'Nonaktif dulu',
            default => $dir === 'asc' ? 'A–Z' : 'Z–A',
        };
    }

    /** Cek apakah input angka valid (mengakui angka "0" sebagai terisi). */
    public static function isNumericInput(mixed $value): bool
    {
        if ($value === null || is_array($value)) {
            return false;
        }

        $str = trim((string) $value);

        return $str !== '' && is_numeric($str);
    }

    /** Cek format tanggal YYYY-MM-DD yang aman dipakai untuk whereDate. */
    public static function isDateInput(mixed $value): bool
    {
        return is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', trim($value)) === 1;
    }
}
