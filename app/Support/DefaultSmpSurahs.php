<?php

namespace App\Support;

use App\Models\SchoolSurah;

/**
 * Data bawaan Hafalan Surah jenjang SMP (bersumber dari hafalan.smpitarrasyid.sch.id).
 * Berisi 49 surah (Al-Fatihah, Juz 30, dan Juz 29) beserta teks ayat Arab Utsmani lengkap.
 */
class DefaultSmpSurahs
{
    /** @return list<array<string, mixed>> */
    public static function all(): array
    {
        $path = database_path('data/smp_hafalan_surahs.json');
        if (! is_file($path)) {
            return [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);

        return is_array($decoded) ? $decoded : [];
    }

    /** Isi data bawaan SMP ke sekolah tertentu jika belum memiliki data hafalan (idempoten). */
    public static function seedForSchool(int $schoolId): int
    {
        if (SchoolSurah::where('school_id', $schoolId)->exists()) {
            return 0;
        }

        $items = self::all();
        if ($items === []) {
            return 0;
        }

        $now = now();
        $rows = array_map(fn (array $item) => [
            'school_id' => $schoolId,
            'grade' => (string) ($item['grade'] ?? ''),
            'semester' => (string) ($item['semester'] ?? ''),
            'surah_number' => (int) ($item['surah_number'] ?? 1),
            'name' => (string) ($item['name'] ?? ''),
            'arabic_name' => $item['arabic_name'] ?? null,
            'meaning' => $item['meaning'] ?? null,
            'juz' => $item['juz'] ?? null,
            'ayat_count' => isset($item['ayat_count']) ? (int) $item['ayat_count'] : null,
            'verses_text' => $item['verses_text'] ?? null,
            'notes' => null,
            'sort' => (int) ($item['sort'] ?? 1),
            'created_at' => $now,
            'updated_at' => $now,
        ], $items);

        foreach (array_chunk($rows, 20) as $chunk) {
            SchoolSurah::insert($chunk);
        }

        return count($rows);
    }
}
