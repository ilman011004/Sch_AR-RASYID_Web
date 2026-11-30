<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Advantage extends Model
{
    protected $guarded = ['id'];

    /** Pilihan ikon SVG seragam untuk panel admin. */
    public const ICON_OPTIONS = [
        '' => 'Otomatis sesuai judul',
        'book-open' => 'Buku / Tahfidz & Akademik',
        'school' => 'Sekolah / Masjid & Ibadah',
        'compass' => 'Kompas / Outbound & Alam',
        'tent' => 'Tenda / Perkemahan & Pramuka',
        'moon' => 'Bulan / Bina Iman & Takwa',
        'bus' => 'Bus / Study Tour & Kunjungan',
        'heart-handshake' => 'Kepedulian / Akhlak & Berbagi',
        'trophy' => 'Piala / Prestasi & Lomba',
        'award' => 'Medali / Penghargaan',
        'sprout' => 'Tunas / Lingkungan & Karakter',
        'graduation' => 'Toga / Lulusan Unggul',
        'shield-check' => 'Perisai / Lingkungan Aman',
        'users' => 'Komunitas / Kerja Sama',
        'globe' => 'Bola Dunia / Bahasa & Wawasan',
        'laptop' => 'Laptop / Teknologi & Digital',
        'palette' => 'Palet / Seni & Kreativitas',
        'star' => 'Bintang / Program Unggulan',
        'sparkles' => 'Cahaya / Inspirasi',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Selalu mengembalikan nama ikon SVG yang valid (menggantikan emoji mentah
     * maupun memilih otomatis berdasarkan kata kunci pada judul).
     */
    public function resolveIcon(): string
    {
        $raw = trim((string) $this->icon);

        if ($raw !== '' && array_key_exists($raw, self::ICON_OPTIONS)) {
            return $raw;
        }

        // Pemetaan emoji lama ke ikon SVG seragam (menghapus variation selector FE0F)
        $cleanEmoji = str_replace("\u{FE0F}", '', $raw);
        $emojiMap = [
            '📖' => 'book-open', '📚' => 'book-open', '📕' => 'book-open', '📗' => 'book-open', '📘' => 'book-open',
            '🕌' => 'school', '🏫' => 'school',
            '🧗' => 'compass', '🧭' => 'compass', '⛰' => 'compass', '🏔' => 'compass', '🏃' => 'compass',
            '🏕' => 'tent', '⛺' => 'tent',
            '🌙' => 'moon', '☪' => 'moon', '🤲' => 'moon', '🙏' => 'moon',
            '🚌' => 'bus', '🚍' => 'bus', '🚐' => 'bus', '🚗' => 'bus',
            '🤝' => 'heart-handshake', '❤' => 'heart-handshake', '💚' => 'heart-handshake', '💝' => 'heart-handshake',
            '🏆' => 'trophy', '🥇' => 'award', '🎖' => 'award', '🏅' => 'award',
            '🌱' => 'sprout', '🌿' => 'sprout', '🌳' => 'sprout',
            '🎓' => 'graduation',
            '⭐' => 'star', '🌟' => 'sparkles', '✨' => 'sparkles',
            '🛡' => 'shield-check',
            '👥' => 'users',
            '🌍' => 'globe', '🌐' => 'globe',
            '💻' => 'laptop', '🖥' => 'laptop',
            '🎨' => 'palette',
        ];

        foreach ($emojiMap as $emoji => $svgName) {
            if ($cleanEmoji !== '' && str_contains($cleanEmoji, $emoji)) {
                return $svgName;
            }
        }

        // Deteksi otomatis dari kata kunci judul/deskripsi agar tidak pernah ada emoji mentah
        $text = mb_strtolower(trim($this->title.' '.$this->description));

        return match (true) {
            str_contains($text, 'outbound'), str_contains($text, 'luar ruangan'), str_contains($text, 'petualang') => 'compass',
            str_contains($text, 'kemah'), str_contains($text, 'pramuka'), str_contains($text, 'persami'), str_contains($text, 'perjusa') => 'tent',
            str_contains($text, 'malam'), str_contains($text, 'mabit'), str_contains($text, 'iman'), str_contains($text, 'taqwa'), str_contains($text, 'takwa'), str_contains($text, 'spiritual'), str_contains($text, 'doa') => 'moon',
            str_contains($text, 'tour'), str_contains($text, 'kunjungan'), str_contains($text, 'wisata'), str_contains($text, 'outing') => 'bus',
            str_contains($text, 'sedekah'), str_contains($text, 'berbagi'), str_contains($text, 'peduli'), str_contains($text, 'akhlak'), str_contains($text, 'sosial') => 'heart-handshake',
            str_contains($text, 'tahfidz'), str_contains($text, 'tahfiz'), str_contains($text, 'hafal'), str_contains($text, 'surah'), str_contains($text, 'quran'), str_contains($text, "qur'an"), str_contains($text, 'hadis'), str_contains($text, 'baca'), str_contains($text, 'belajar') => 'book-open',
            str_contains($text, 'shalat'), str_contains($text, 'sholat'), str_contains($text, 'dhuha'), str_contains($text, 'masjid'), str_contains($text, 'ibadah') => 'school',
            str_contains($text, 'prestasi'), str_contains($text, 'lomba'), str_contains($text, 'juara') => 'trophy',
            str_contains($text, 'lingkungan'), str_contains($text, 'hijau'), str_contains($text, 'alam') => 'sprout',
            str_contains($text, 'aman'), str_contains($text, 'nyaman'), str_contains($text, 'karakter') => 'shield-check',
            str_contains($text, 'bahasa'), str_contains($text, 'inggris'), str_contains($text, 'arab'), str_contains($text, 'internasional') => 'globe',
            str_contains($text, 'komputer'), str_contains($text, 'digital'), str_contains($text, 'teknologi'), str_contains($text, 'sains') => 'laptop',
            str_contains($text, 'seni'), str_contains($text, 'kreatif'), str_contains($text, 'musik') => 'palette',
            default => 'sparkles',
        };
    }

    /** Merapikan penulisan judul sesuai kaidah PUEBI/EYD (spasi, tanda hubung hari, ejaan baku, kata hubung). */
    public function formattedTitle(): string
    {
        $title = trim((string) preg_replace('/\s+/u', ' ', (string) $this->title));

        if ($title === '') {
            return '';
        }

        // Perbaiki pola rentang hari dan ejaan baku KBBI yang sering keliru
        $title = preg_replace('/\bJumat\s+Sabtu\b/iu', 'Jumat–Sabtu', $title);
        $title = preg_replace('/\bSabtu\s+Minggu\b/iu', 'Sabtu–Minggu', $title);
        $title = preg_replace_callback('/\btaqwa\b/iu', fn ($m) => ctype_upper($m[0][0]) ? 'Takwa' : 'takwa', $title);
        $title = preg_replace_callback('/\bhadist\b/iu', fn ($m) => ctype_upper($m[0][0]) ? 'Hadis' : 'hadis', $title);

        // Kata hubung di tengah judul ditulis huruf kecil (sesuai PUEBI)
        $title = preg_replace_callback(
            '/(?<=\S)\s+(Dan|Di|Ke|Dari|Yang|Untuk|Dengan|Serta|Pada)\s+/u',
            fn ($m) => ' '.mb_strtolower($m[1]).' ',
            $title
        );

        return rtrim($title, '.');
    }

    /** Merapikan deskripsi agar spasi bersih dan tanda baca penutup selalu konsisten. */
    public function formattedDescription(): string
    {
        $desc = trim((string) preg_replace('/\s+/u', ' ', (string) $this->description));

        if ($desc === '') {
            return '';
        }

        if (! preg_match('/[.!?…]$/u', $desc)) {
            $desc .= '.';
        }

        return $desc;
    }
}
