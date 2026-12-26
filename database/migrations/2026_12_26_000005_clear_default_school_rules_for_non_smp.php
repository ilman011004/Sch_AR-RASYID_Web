<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('schools') || ! Schema::hasTable('school_rules')) {
            return;
        }

        $nonSmpIds = DB::table('schools')
            ->whereRaw('LOWER(COALESCE(level, \'\')) != ?', ['smp'])
            ->whereRaw('LOWER(COALESCE(slug, \'\')) != ?', ['smp'])
            ->pluck('id');

        if ($nonSmpIds->isNotEmpty()) {
            DB::table('school_rules')->whereIn('school_id', $nonSmpIds)->delete();
        }
    }

    public function down(): void
    {
        // Pembersihan data bawaan non-SMP bersifat satu arah.
    }
};
