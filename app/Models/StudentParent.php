<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentParent extends Model
{
    protected $guarded = ['id'];

    public const EDUCATIONS = [
        'Tidak sekolah',
        'SD / sederajat',
        'SMP / sederajat',
        'SMA / sederajat',
        'D1 - D3',
        'S1 / D4',
        'S2',
        'S3',
    ];

    public const INCOMES = [
        'Kurang dari Rp 1.000.000',
        'Rp 1.000.000 - Rp 2.000.000',
        'Rp 2.000.000 - Rp 5.000.000',
        'Rp 5.000.000 - Rp 10.000.000',
        'Lebih dari Rp 10.000.000',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'student_parent_id');
    }

    /** Nama utama yang ditampilkan (prioritas Ayah → Ibu → Wali). */
    public function primaryName(): string
    {
        return $this->father_name
            ?: $this->mother_name
            ?: $this->guardian_name
            ?: '-';
    }

    /** Ringkasan nama untuk dropdown / tampilan cepat. */
    public function displayLabel(): string
    {
        $parts = array_values(array_filter([
            $this->father_name,
            $this->mother_name,
        ]));

        if ($parts !== []) {
            $label = implode(' / ', $parts);
        } elseif ($this->guardian_name) {
            $label = $this->guardian_name.' (Wali)';
        } else {
            $label = 'Orang Tua #'.$this->id;
        }

        return $this->phone ? $label.' — '.$this->phone : $label;
    }

    /** Tautan WhatsApp siap klik bila nomor HP tersedia. */
    public function waLink(): ?string
    {
        $phone = preg_replace('/\D+/', '', (string) $this->phone);
        if ($phone === '') {
            return null;
        }

        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        }

        return 'https://wa.me/'.$phone;
    }
}
