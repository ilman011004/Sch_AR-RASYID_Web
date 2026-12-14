<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Registration extends Model
{
    protected $guarded = ['id'];

    /** Kolom dokumen yang boleh diunduh admin. */
    public const DOCS = [
        'doc_birth_cert' => 'Akta kelahiran',
        'doc_family_card' => 'Kartu keluarga',
        'doc_photo' => 'Pas foto',
    ];

    public const STAGES = [
        1 => 'Pengumpulan berkas',
        2 => 'Seleksi',
        3 => 'Wawancara',
        4 => 'Selesai',
    ];

    public const STATUSES = [
        'diproses' => 'Dalam proses',
        'diterima' => 'Diterima',
        'ditolak' => 'Tidak diterima',
    ];

    public const TEST_MODES = [
        'online' => 'Online (daring)',
        'offline' => 'Offline (datang ke sekolah)',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'interview_at' => 'datetime',
            'test_at' => 'datetime',
            'docs_verified' => 'boolean',
            'test_score' => 'decimal:2',
            'custom_fields' => 'array',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /** URL atau path pas foto siswa jika diunggah */
    public function photoPath(): ?string
    {
        if ($this->doc_photo) {
            return $this->doc_photo;
        }

        if (! empty($this->custom_fields) && is_array($this->custom_fields)) {
            foreach ($this->custom_fields as $cf) {
                if (($cf['type'] ?? '') === 'file' && filled($cf['value'] ?? null)) {
                    $lbl = mb_strtolower($cf['label'] ?? '');
                    if (str_contains($lbl, 'foto') || str_contains($lbl, 'photo')) {
                        return $cf['value'];
                    }
                }
            }
        }

        return null;
    }

    /** Asal sekolah pendaftar (dari kolom atau custom_fields / template riwayat pendidikan) */
    public function getPreviousSchool(): ?string
    {
        if (filled($this->previous_school) && $this->previous_school !== '-') {
            return $this->previous_school;
        }

        if (! empty($this->custom_fields) && is_array($this->custom_fields)) {
            // 1. Cari yang labelnya "Asal Sekolah" atau "Nama Sekolah" di bawah bagian Riwayat Pendidikan
            foreach ($this->custom_fields as $cf) {
                $lbl = mb_strtolower(trim($cf['label'] ?? ''));
                $sec = mb_strtolower(trim($cf['section'] ?? ''));
                $val = $cf['value'] ?? null;

                if (filled($val) && (str_contains($lbl, 'asal sekolah') || (str_contains($lbl, 'nama sekolah') && str_contains($sec, 'pendidikan')))) {
                    return is_array($val) ? implode(', ', $val) : (string) $val;
                }
            }

            // 2. Fallback cari label yang mengandung "sekolah"
            foreach ($this->custom_fields as $cf) {
                $lbl = mb_strtolower(trim($cf['label'] ?? ''));
                $val = $cf['value'] ?? null;
                if (filled($val) && str_contains($lbl, 'nama sekolah') && ! str_contains($lbl, 'asal')) {
                    return is_array($val) ? implode(', ', $val) : (string) $val;
                }
            }
        }

        return null;
    }

    /** NIK siswa (dari kolom atau custom_fields) */
    public function getNik(): ?string
    {
        if (filled($this->nik) && $this->nik !== '-') {
            return $this->nik;
        }

        if (! empty($this->custom_fields) && is_array($this->custom_fields)) {
            foreach ($this->custom_fields as $cf) {
                $lbl = mb_strtolower(trim($cf['label'] ?? ''));
                $sec = mb_strtolower(trim($cf['section'] ?? ''));
                $val = $cf['value'] ?? null;

                // NIK siswa (bukan NIK ayah / ibu)
                if (filled($val) && preg_match('/\bnik\b/u', $lbl) && ! str_contains($lbl, 'ayah') && ! str_contains($lbl, 'ibu') && ! str_contains($sec, 'ayah') && ! str_contains($sec, 'ibu')) {
                    return is_array($val) ? implode('', $val) : (string) $val;
                }
            }
        }

        return null;
    }

    /** Akun orang tua pemilik pendaftaran. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Data siswa hasil salinan dari pendaftaran ini (jika sudah diterima & disinkronkan). */
    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function stageLabel(): string
    {
        return self::STAGES[$this->stage] ?? '-';
    }

    public function testModeLabel(): ?string
    {
        return self::TEST_MODES[$this->test_mode] ?? null;
    }

    /** Semua dokumen wajib sudah diunggah. */
    public function docsComplete(): bool
    {
        foreach (array_keys(self::DOCS) as $field) {
            if (empty($this->{$field})) {
                return false;
            }
        }

        return true;
    }

    public function scoreLabel(): ?string
    {
        if ($this->test_score === null) {
            return null;
        }

        return rtrim(rtrim(number_format((float) $this->test_score, 2, ',', '.'), '0'), ',');
    }

    /** Baris-baris jadwal tes seleksi (kosong bila belum diisi). */
    public function testScheduleText(): string
    {
        if (! $this->test_at) {
            return '';
        }

        $isOnline = $this->test_mode === 'online';

        $lines = [
            'Waktu : '.$this->test_at->translatedFormat('l, d F Y').', pukul '.$this->test_at->format('H:i'),
            'Cara  : '.($this->testModeLabel() ?? '-'),
            ($isOnline ? 'Tautan/platform: ' : 'Tempat: ').$this->test_place,
        ];

        if ($this->test_info) {
            $lines[] = 'Catatan: '.$this->test_info;
        }

        return implode("\n", $lines);
    }

    /** Baris-baris jadwal wawancara (kosong bila belum diisi). */
    public function interviewScheduleText(): string
    {
        if (! $this->interview_at) {
            return '';
        }

        $lines = [
            'Waktu : '.$this->interview_at->translatedFormat('l, d F Y').', pukul '.$this->interview_at->format('H:i'),
            'Tempat: '.$this->interview_place,
        ];

        if ($this->interview_note) {
            $lines[] = 'Catatan: '.$this->interview_note;
        }

        return implode("\n", $lines);
    }

    /** Isi pesan sesuai tahap saat ini. Dipakai untuk email dan WhatsApp. */
    public function stageMessage(): string
    {
        $name = $this->student_name;
        $no = $this->reg_number;
        $school = $this->school->name;
        $note = $this->admin_note ? "\n\nCatatan sekolah: {$this->admin_note}" : '';

        if ($this->stage >= 4) {
            return $this->status === 'diterima'
                ? "Alhamdulillah, selamat! {$name} ({$no}) dinyatakan DITERIMA di {$school}. "
                    ."Silakan menghubungi sekolah untuk informasi daftar ulang.{$note}"
                : "Mohon maaf, {$name} ({$no}) belum dapat kami terima di {$school} pada penerimaan kali ini. "
                    ."Terima kasih telah mendaftar dan semoga sukses selalu.{$note}";
        }

        if ($this->stage === 3) {
            $head = "Selamat, {$name} ({$no}) lolos Tahap 2 (Seleksi) dan melanjutkan ke Tahap 3: Wawancara.";
            $schedule = $this->interviewScheduleText();

            return $schedule !== ''
                ? "{$head}\n\nJadwal wawancara:\n{$schedule}\n\nMohon hadir tepat waktu bersama orang tua/wali.{$note}"
                : "{$head}\n\nJadwal wawancara akan kami informasikan segera.{$note}";
        }

        if ($this->stage === 2) {
            $head = "Selamat, {$name} ({$no}) lolos Tahap 1 (Pengumpulan Berkas) dan melanjutkan ke Tahap 2: Seleksi.";
            $schedule = $this->testScheduleText();

            return $schedule !== ''
                ? "{$head}\n\nJadwal tes seleksi:\n{$schedule}\n\nMohon hadir/bergabung tepat waktu.{$note}"
                : "{$head}\n\nJadwal tes seleksi (waktu serta online atau offline) akan kami informasikan segera.{$note}";
        }

        return "Pendaftaran {$name} ({$no}) sudah kami terima di {$school}. "
            ."Saat ini berkas sedang diperiksa panitia. Kami akan menghubungi Anda bila berkas sudah dinyatakan lengkap.{$note}";
    }

    /** Tautan WhatsApp berisi pesan siap kirim ke orang tua. */
    public function waLink(): ?string
    {
        $phone = preg_replace('/\D+/', '', (string) $this->parent_phone);

        if ($phone === '') {
            return null;
        }

        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        }

        $text = "Assalamualaikum, Bapak/Ibu {$this->parent_name}.\n\n"
            .$this->stageMessage()
            ."\n\nPantau status pendaftaran: ".route('ppdb.status', $this->school)
            ."\n\n".$this->school->name;

        return 'https://wa.me/'.$phone.'?text='.rawurlencode($text);
    }
}