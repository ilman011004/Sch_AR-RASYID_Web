<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolSurah extends Model
{
    protected $guarded = ['id'];

    public const DEFAULT_SEMESTERS = [
        'Semester Ganjil',
        'Semester Genap',
    ];

    public const DEFAULT_JUZ = [
        'Juz 30',
        'Juz 29',
        'Juz 28',
        'Juz 1',
    ];

    protected function casts(): array
    {
        return [
            'surah_number' => 'integer',
            'ayat_count' => 'integer',
            'sort' => 'integer',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /** Saran daftar kelas sesuai jenjang sekolah untuk form admin. */
    public static function defaultGradesForLevel(?string $level): array
    {
        return match (strtolower((string) $level)) {
            'paud', 'tk' => ['Kelompok A', 'Kelompok B'],
            'sd' => ['Kelas I', 'Kelas II', 'Kelas III', 'Kelas IV', 'Kelas V', 'Kelas VI'],
            'smp' => ['Kelas VII', 'Kelas VIII', 'Kelas IX'],
            'sma' => ['Kelas X', 'Kelas XI', 'Kelas XII'],
            default => ['Kelas I', 'Kelas II', 'Kelas III', 'Kelas VII', 'Kelas VIII', 'Kelas IX'],
        };
    }

    /** Ekspresi SQL portabel (PostgreSQL, MySQL, SQLite) agar urutan kelas Romawi/angka selalu rapi. */
    public static function gradeOrderSql(): string
    {
        return "CASE LOWER(grade)
            WHEN 'kb' THEN 1
            WHEN 'paud' THEN 2
            WHEN 'kelompok a' THEN 3
            WHEN 'tk a' THEN 4
            WHEN 'kelompok b' THEN 5
            WHEN 'tk b' THEN 6
            WHEN 'kelas i' THEN 11
            WHEN 'kelas 1' THEN 11
            WHEN 'kelas ii' THEN 12
            WHEN 'kelas 2' THEN 12
            WHEN 'kelas iii' THEN 13
            WHEN 'kelas 3' THEN 13
            WHEN 'kelas iv' THEN 14
            WHEN 'kelas 4' THEN 14
            WHEN 'kelas v' THEN 15
            WHEN 'kelas 5' THEN 15
            WHEN 'kelas vi' THEN 16
            WHEN 'kelas 6' THEN 16
            WHEN 'kelas vii' THEN 17
            WHEN 'kelas 7' THEN 17
            WHEN 'kelas viii' THEN 18
            WHEN 'kelas 8' THEN 18
            WHEN 'kelas ix' THEN 19
            WHEN 'kelas 9' THEN 19
            WHEN 'kelas x' THEN 20
            WHEN 'kelas 10' THEN 20
            WHEN 'kelas xi' THEN 21
            WHEN 'kelas 11' THEN 21
            WHEN 'kelas xii' THEN 22
            WHEN 'kelas 12' THEN 22
            ELSE 99 END";
    }

    /** Ekspresi SQL portabel agar Semester Ganjil selalu tampil sebelum Semester Genap. */
    public static function semesterOrderSql(): string
    {
        return "CASE LOWER(semester)
            WHEN 'semester ganjil' THEN 1
            WHEN 'ganjil' THEN 1
            WHEN 'semester 1' THEN 1
            WHEN 'semester genap' THEN 2
            WHEN 'genap' THEN 2
            WHEN 'semester 2' THEN 2
            ELSE 9 END";
    }

    /** Urutan baku: Kelas -> Semester -> Urutan (1..N per kelas & semester) -> ID. */
    public function scopeOrderByDefault(Builder $query): Builder
    {
        return $query
            ->orderByRaw(self::gradeOrderSql())
            ->orderByRaw('LOWER(grade) asc')
            ->orderByRaw(self::semesterOrderSql())
            ->orderByRaw('LOWER(semester) asc')
            ->orderBy('sort', 'asc')
            ->orderBy('id', 'asc');
    }

    /** Daftar baris ayat Arab yang siap dibaca / dipakai pada mode hafalan. */
    public function versesList(): array
    {
        $raw = trim((string) $this->verses_text);
        if ($raw === '') {
            return [];
        }

        $lines = preg_split('/\R+/u', $raw) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn (string $v) => $v !== ''));
    }

    public function hasVerses(): bool
    {
        return trim((string) $this->verses_text) !== '';
    }
}
