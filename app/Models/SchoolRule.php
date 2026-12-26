<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolRule extends Model
{
    protected $guarded = ['id'];

    /** Komponen bawaan sebagai pilihan cepat di panel admin (admin tetap bebas mengetik komponen baru). */
    public const DEFAULT_COMPONENTS = [
        'Kedisiplinan',
        'Kerapian',
        'Akhlak dan Perilaku',
        'Kebersihan',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'sort' => 'integer',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    /** Ekspresi SQL portabel (PostgreSQL, MySQL, SQLite) untuk urutan komponen baku. */
    public static function componentOrderSql(): string
    {
        return "CASE LOWER(component)
            WHEN 'kedisiplinan' THEN 1
            WHEN 'kerapian' THEN 2
            WHEN 'akhlak dan perilaku' THEN 3
            WHEN 'kebersihan' THEN 4
            ELSE 5 END";
    }

    /** Urutan baku: kelompokkan per komponen lalu urutan (1..N) di dalam masing-masing komponen. */
    public function scopeOrderByDefault(Builder $query): Builder
    {
        return $query
            ->orderByRaw(self::componentOrderSql())
            ->orderByRaw('LOWER(component) asc')
            ->orderBy('sort', 'asc')
            ->orderBy('id', 'asc');
    }

    /** Kategori tingkat pelanggaran berdasarkan skor untuk pewarnaan lencana. */
    public function severity(): string
    {
        return match (true) {
            $this->score >= 76 => 'critical',
            $this->score >= 46 => 'high',
            $this->score >= 16 => 'medium',
            default => 'low',
        };
    }

    public function severityLabel(): string
    {
        return match ($this->severity()) {
            'critical' => 'Sangat berat',
            'high' => 'Berat',
            'medium' => 'Sedang',
            default => 'Ringan',
        };
    }
}
