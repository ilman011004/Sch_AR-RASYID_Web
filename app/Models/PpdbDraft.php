<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PpdbDraft extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'current_step' => 'integer',
            'data' => 'array',
            'files' => 'array',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Hapus semua berkas sementara di disk privat lalu hapus baris draf. */
    public function purgeFilesAndDelete(array $skipPaths = []): void
    {
        foreach ($this->files ?? [] as $meta) {
            $path = is_array($meta) ? ($meta['path'] ?? null) : null;
            if ($path && ! in_array($path, $skipPaths, true)) {
                Storage::disk('local')->delete($path);
            }
        }

        $this->delete();
    }
}
