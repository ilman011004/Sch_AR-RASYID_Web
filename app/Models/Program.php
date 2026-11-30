<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Program extends Model
{
    protected $guarded = ['id'];

    /** Definisi klaster bidang pengembangan ekstrakurikuler (urut tampil di filter). */
    public const EXTRACURRICULAR_DOMAINS = [
        'keislaman' => [
            'label' => 'Keislaman & Tahfidz',
            'short' => 'Keislaman',
            'en' => 'Islamic & Character',
            'tone' => 'emerald',
        ],
        'olahraga' => [
            'label' => 'Olahraga & Bela Diri',
            'short' => 'Olahraga',
            'en' => 'Sports & Athletics',
            'tone' => 'navy',
        ],
        'seni' => [
            'label' => 'Seni & Kreativitas',
            'short' => 'Seni & Budaya',
            'en' => 'Arts & Creativity',
            'tone' => 'plum',
        ],
        'sains' => [
            'label' => 'Sains, Bahasa & Teknologi',
            'short' => 'Sains & Bahasa',
            'en' => 'STEM & Languages',
            'tone' => 'sapphire',
        ],
        'kepanduan' => [
            'label' => 'Kepanduan & Kepemimpinan',
            'short' => 'Kepanduan',
            'en' => 'Scouting & Leadership',
            'tone' => 'forest',
        ],
        'umum' => [
            'label' => 'Pengembangan Diri',
            'short' => 'Pengembangan Diri',
            'en' => 'Personal Growth',
            'tone' => 'brand',
        ],
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Deteksi otomatis klaster bidang, ikon SVG seragam, dan nada visual
     * untuk setiap kegiatan ekstrakurikuler berdasarkan judul & deskripsi.
     *
     * @return array{domain: string, label: string, short: string, en: string, tone: string, icon: string}
     */
    public function extracurricularMeta(): array
    {
        $title = mb_strtolower(trim((string) $this->title));
        $text = mb_strtolower(trim($this->title.' '.$this->description));

        $containsAny = static function (string $haystack, array $needles): bool {
            foreach ($needles as $needle) {
                if (str_contains($haystack, $needle)) {
                    return true;
                }
            }

            return false;
        };

        // Prioritaskan kecocokan pada judul agar deskripsi umum (mis. "berakhlak islami") tidak salah klasifikasi
        $domain = match (true) {
            $containsAny($title, ['tahfidz', 'tahfiz', 'tahsin', 'tilawah', 'qiro', 'qira', 'quran', "qur'an", 'hadroh', 'hadrah', 'marawis', 'rohis', 'dai', "da'i", 'mtq', 'tartil', 'adzan', 'azan', 'banjari', 'nasyid', 'islami', 'iqra', 'iqro']) => 'keislaman',
            $containsAny($title, ['futsal', 'sepak bola', 'sepakbola', 'soccer', 'basket', 'voli', 'volley', 'badminton', 'bulu tangkis', 'bulutangkis', 'renang', 'swimming', 'panahan', 'archery', 'taekwondo', 'karate', 'silat', 'tapak suci', 'bela diri', 'beladiri', 'atletik', 'tenis', 'catur', 'chess', 'olahraga', 'sport', 'senam', 'berkuda']) => 'olahraga',
            $containsAny($title, ['lukis', 'melukis', 'gambar', 'menggambar', 'kaligrafi', 'tari', 'dance', 'musik', 'music', 'paduan suara', 'choir', 'vokal', 'angklung', 'drum band', 'drumband', 'marching', 'teater', 'drama', 'desain', 'foto', 'fotografi', 'sinema', 'film', 'kriya', 'kerajinan', 'seni', 'art', 'sastra', 'puisi', 'mading', 'jurnalistik', 'komik']) => 'seni',
            $containsAny($title, ['robot', 'coding', 'koding', 'komputer', 'it ', ' it', 'tik', 'digital', 'sains', 'science', 'ipa', 'olimpiade', 'matematika', 'math', 'english', 'inggris', 'arab', 'bahasa', 'public speaking', 'pidato', 'debat', 'kir', 'karya ilmiah', 'eksperimen', 'stem', 'multimedia']) => 'sains',
            $containsAny($title, ['pramuka', 'hizbul', 'scout', 'pmr', 'palang merah', 'paskibra', 'paskibraka', 'dokter kecil', 'dokcil', 'kepanduan', 'leadership', 'kepemimpinan', 'outbound', 'alam', 'pecinta alam', 'pencinta alam', 'uks', 'pks', 'osis']) => 'kepanduan',
            $containsAny($text, ['tahfidz', 'tahfiz', 'tahsin', 'tilawah', "qur'an", 'quran', 'hadroh', 'marawis']) => 'keislaman',
            $containsAny($text, ['futsal', 'basket', 'voli', 'badminton', 'renang', 'panahan', 'taekwondo', 'karate', 'silat', 'olahraga', 'bela diri']) => 'olahraga',
            $containsAny($text, ['melukis', 'menggambar', 'kaligrafi', 'tari', 'musik', 'paduan suara', 'teater', 'fotografi', 'seni', 'kreativitas']) => 'seni',
            $containsAny($text, ['robotik', 'coding', 'komputer', 'sains', 'olimpiade', 'bahasa inggris', 'bahasa arab', 'karya ilmiah']) => 'sains',
            $containsAny($text, ['pramuka', 'kepanduan', 'palang merah', 'paskibra', 'kepemimpinan']) => 'kepanduan',
            default => 'umum',
        };

        $icon = match (true) {
            $containsAny($title, ['panahan', 'archery', 'target']) => 'target',
            $containsAny($title, ['taekwondo', 'karate', 'silat', 'tapak suci', 'bela diri', 'beladiri']) => 'shield-check',
            $containsAny($title, ['futsal', 'sepak bola', 'sepakbola', 'basket', 'voli', 'badminton', 'bulu tangkis', 'renang', 'atletik', 'tenis', 'catur', 'olahraga', 'berkuda']) => 'trophy',
            $containsAny($title, ['musik', 'paduan suara', 'vokal', 'angklung', 'hadroh', 'hadrah', 'marawis', 'nasyid', 'banjari', 'drum band', 'drumband', 'marching']) => 'music',
            $containsAny($title, ['kaligrafi', 'sastra', 'puisi', 'jurnalistik', 'mading', 'menulis']) => 'feather',
            $containsAny($title, ['lukis', 'gambar', 'desain', 'kriya', 'kerajinan', 'seni', 'tari', 'teater', 'drama', 'foto', 'komik']) => 'palette',
            $containsAny($title, ['robot', 'coding', 'koding', 'komputer', 'digital', 'tik', 'multimedia']) => 'cpu',
            $containsAny($title, ['sains', 'science', 'ipa', 'kir', 'karya ilmiah', 'eksperimen', 'olimpiade', 'matematika']) => 'flask',
            $containsAny($title, ['english', 'inggris', 'arab', 'bahasa']) => 'globe',
            $containsAny($title, ['tahfidz', 'tahfiz', 'tahsin', 'quran', "qur'an", 'tartil', 'iqra', 'iqro']) => 'book-open',
            $containsAny($title, ['dai', "da'i", 'pidato', 'public speaking', 'debat', 'qiro', 'tilawah', 'adzan']) => 'mic',
            $containsAny($title, ['pramuka', 'hizbul', 'scout', 'outbound', 'alam']) => 'tent',
            $containsAny($title, ['paskibra', 'paskibraka', 'kepemimpinan', 'leadership', 'osis']) => 'flag',
            $containsAny($title, ['pmr', 'palang merah', 'dokter kecil', 'dokcil', 'uks']) => 'heart-handshake',
            default => match ($domain) {
                'keislaman' => 'moon',
                'olahraga' => 'trophy',
                'seni' => 'palette',
                'sains' => 'flask',
                'kepanduan' => 'compass',
                default => 'sparkles',
            },
        };

        $info = self::EXTRACURRICULAR_DOMAINS[$domain];

        return [
            'domain' => $domain,
            'label' => $info['label'],
            'short' => $info['short'],
            'en' => $info['en'],
            'tone' => $info['tone'],
            'icon' => $icon,
        ];
    }
}