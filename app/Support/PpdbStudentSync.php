<?php

namespace App\Support;

use App\Models\Registration;
use App\Models\Student;
use App\Models\StudentParent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Menyalin data pendaftar PPDB yang diterima ke tabel Data Orang Tua & Data Siswa
 * secara otomatis (idempoten, tidak menduplikasi siswa maupun orang tua).
 */
class PpdbStudentSync
{
    /**
     * Sinkronkan satu pendaftaran PPDB ke tabel student_parents dan students.
     *
     * @return array{student: Student, parent: ?StudentParent, created: bool}
     */
    public static function syncFromRegistration(Registration $registration): array
    {
        return DB::transaction(function () use ($registration) {
            $existing = Student::where('registration_id', $registration->id)->first();
            if ($existing) {
                return [
                    'student' => $existing,
                    'parent' => $existing->parent,
                    'created' => false,
                ];
            }

            $parentData = self::extractParentData($registration);
            $parent = self::findOrCreateParent($registration, $parentData);
            $photoPath = self::copyPhoto($registration);

            $student = Student::create([
                'school_id' => $registration->school_id,
                'student_parent_id' => $parent?->id,
                'registration_id' => $registration->id,
                'entry_year' => $registration->year,
                'status' => 'aktif',
                'name' => $registration->student_name,
                'nik' => $registration->getNik(),
                'gender' => in_array($registration->gender, ['L', 'P'], true) ? $registration->gender : 'L',
                'birth_place' => self::cleanValue($registration->birth_place),
                'birth_date' => $registration->birth_date,
                'religion' => self::cleanValue($registration->religion),
                'address' => self::cleanValue($registration->address),
                'previous_school' => self::cleanValue($registration->getPreviousSchool()),
                'photo' => $photoPath,
            ]);

            return [
                'student' => $student,
                'parent' => $parent,
                'created' => true,
            ];
        });
    }

    /** Sinkronkan seluruh pendaftar berstatus "diterima" di satu sekolah yang belum masuk Data Siswa. */
    public static function syncAcceptedForSchool(int $schoolId): int
    {
        $pending = Registration::with('user')
            ->where('school_id', $schoolId)
            ->where('status', 'diterima')
            ->whereDoesntHave('student')
            ->orderBy('year')
            ->orderBy('seq')
            ->get();

        $created = 0;
        foreach ($pending as $reg) {
            $result = self::syncFromRegistration($reg);
            if ($result['created']) {
                $created++;
            }
        }

        return $created;
    }

    /** Ambil data inti Ayah, Ibu, Wali, dan Kontak dari custom_fields + kolom utama PPDB. */
    private static function extractParentData(Registration $r): array
    {
        $fields = is_array($r->custom_fields) ? $r->custom_fields : [];

        $fatherName = self::pickField($fields, ['f_father_name'], 'ayah', ['nama']);
        $fatherNik = self::pickField($fields, ['f_father_nik'], 'ayah', ['nik']);
        $fatherJob = self::pickField($fields, ['f_father_job'], 'ayah', ['pekerjaan']);
        $fatherEdu = self::pickField($fields, ['f_father_edu'], 'ayah', ['pendidikan']);
        $fatherIncome = self::pickField($fields, ['f_father_income'], 'ayah', ['penghasilan']);

        $motherName = self::pickField($fields, ['f_mother_name'], 'ibu', ['nama']);
        $motherNik = self::pickField($fields, ['f_mother_nik'], 'ibu', ['nik']);
        $motherJob = self::pickField($fields, ['f_mother_job'], 'ibu', ['pekerjaan']);
        $motherEdu = self::pickField($fields, ['f_mother_edu'], 'ibu', ['pendidikan']);
        $motherIncome = self::pickField($fields, ['f_mother_income'], 'ibu', ['penghasilan']);

        $guardianName = self::pickField($fields, ['f_guardian_name'], 'wali', ['nama']);
        $guardianRelation = self::pickField($fields, ['f_guardian_relation'], 'wali', ['hubungan']);
        $guardianJob = self::pickField($fields, ['f_guardian_job'], 'wali', ['pekerjaan']);

        $phone = self::cleanValue(self::pickField($fields, ['f_parent_phone'], null, ['hp', 'whatsapp']) ?? $r->parent_phone);
        $email = self::cleanValue(self::pickField($fields, ['f_parent_email'], null, ['email']) ?? $r->parent_email ?? $r->user?->email);

        if (! $fatherName && ! $motherName && ! $guardianName) {
            $fatherName = self::cleanValue($r->parent_name);
        }
        if (! $fatherJob && $fatherName && self::cleanValue($r->parent_job)) {
            $fatherJob = self::cleanValue($r->parent_job);
        }

        return [
            'father_name' => self::limitStr($fatherName, 150),
            'father_nik' => self::limitStr($fatherNik, 20),
            'father_job' => self::limitStr($fatherJob, 150),
            'father_education' => self::limitStr($fatherEdu, 60),
            'father_income' => self::limitStr($fatherIncome, 80),
            'mother_name' => self::limitStr($motherName, 150),
            'mother_nik' => self::limitStr($motherNik, 20),
            'mother_job' => self::limitStr($motherJob, 150),
            'mother_education' => self::limitStr($motherEdu, 60),
            'mother_income' => self::limitStr($motherIncome, 80),
            'guardian_name' => self::limitStr($guardianName, 150),
            'guardian_relation' => self::limitStr($guardianRelation, 80),
            'guardian_job' => self::limitStr($guardianJob, 150),
            'phone' => self::limitStr($phone, 30),
            'email' => $email ? mb_strtolower(self::limitStr($email, 150)) : null,
            'address' => self::cleanValue($r->address),
        ];
    }

    /** Cari data orang tua yang sama di sekolah ini agar kakak-adik tidak membuat duplikat. */
    private static function findOrCreateParent(Registration $r, array $data): StudentParent
    {
        $existing = null;

        if ($r->user_id) {
            $existing = StudentParent::where('school_id', $r->school_id)
                ->where('user_id', $r->user_id)
                ->first();
        }

        if (! $existing && filled($data['email'])) {
            $existing = StudentParent::where('school_id', $r->school_id)
                ->whereRaw('LOWER(email) = ?', [mb_strtolower($data['email'])])
                ->first();
        }

        if (! $existing && filled($data['phone'])) {
            $digits = preg_replace('/\D+/', '', $data['phone']);
            if (strlen($digits) >= 8) {
                $existing = StudentParent::where('school_id', $r->school_id)
                    ->where('phone', $data['phone'])
                    ->first();
            }
        }

        if ($existing) {
            // Lengkapi kolom kosong tanpa menimpa data yang sudah pernah diperbarui admin
            $fill = [];
            foreach ($data as $k => $v) {
                if (filled($v) && blank($existing->{$k})) {
                    $fill[$k] = $v;
                }
            }
            if ($r->user_id && ! $existing->user_id) {
                $fill['user_id'] = $r->user_id;
            }
            if ($fill !== []) {
                $existing->update($fill);
            }

            return $existing;
        }

        return StudentParent::create($data + [
            'school_id' => $r->school_id,
            'user_id' => $r->user_id,
        ]);
    }

    /** Salin pas foto siswa dari berkas PPDB ke folder privat students/ agar arsip terpisah aman. */
    private static function copyPhoto(Registration $r): ?string
    {
        $src = $r->photoPath();
        if (! $src || ! Storage::disk('local')->exists($src)) {
            return null;
        }

        $ext = strtolower(pathinfo($src, PATHINFO_EXTENSION));
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return null;
        }

        $dest = 'students/'.$r->school_id.'/'.Str::uuid()->toString().'.'.$ext;
        if (Storage::disk('local')->copy($src, $dest)) {
            return $dest;
        }

        return null;
    }

    /** Ambil jawaban dari custom_fields: prioritas ID persis, lalu fallback kecocokan bagian & label. */
    private static function pickField(array $fields, array $ids, ?string $sectionKeyword, array $labelKeywords): ?string
    {
        foreach ($ids as $id) {
            if (isset($fields[$id])) {
                $val = self::stringify($fields[$id]['value'] ?? null);
                if ($val !== null) {
                    return $val;
                }
            }
        }

        foreach ($fields as $cf) {
            if (! is_array($cf) || ($cf['type'] ?? '') === 'file') {
                continue;
            }

            $sec = mb_strtolower(trim((string) ($cf['section'] ?? '')));
            $lbl = mb_strtolower(trim((string) ($cf['label'] ?? '')));

            if ($sectionKeyword !== null) {
                $inSection = str_contains($sec, $sectionKeyword) || str_contains($lbl, $sectionKeyword);
                if (! $inSection) {
                    continue;
                }
                // Hindari "Data Orang Tua / Wali" keliru terbaca sebagai bagian Wali khusus
                if ($sectionKeyword === 'wali' && str_contains($sec, 'orang tua') && ! str_contains($lbl, 'wali')) {
                    continue;
                }
            }

            foreach ($labelKeywords as $kw) {
                if (str_contains($lbl, $kw)) {
                    $val = self::stringify($cf['value'] ?? null);
                    if ($val !== null) {
                        return $val;
                    }
                }
            }
        }

        return null;
    }

    private static function stringify(mixed $value): ?string
    {
        if (is_array($value)) {
            $value = implode(', ', array_filter(array_map('strval', $value)));
        }

        return self::cleanValue($value !== null ? (string) $value : null);
    }

    private static function cleanValue(?string $value): ?string
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '' || $trimmed === '-') {
            return null;
        }

        return $trimmed;
    }

    private static function limitStr(?string $value, int $max): ?string
    {
        if ($value === null) {
            return null;
        }

        return mb_substr($value, 0, $max);
    }
}
