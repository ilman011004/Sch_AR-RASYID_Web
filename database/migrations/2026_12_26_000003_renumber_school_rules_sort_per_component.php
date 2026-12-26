<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $rules = DB::table('school_rules')
            ->select('id', 'school_id', 'component', 'sort')
            ->orderBy('school_id')
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        $counters = [];
        foreach ($rules as $rule) {
            $key = $rule->school_id.'|'.mb_strtolower((string) $rule->component);
            $next = ($counters[$key] ?? 0) + 1;
            $counters[$key] = $next;

            if ((int) $rule->sort !== $next) {
                DB::table('school_rules')
                    ->where('id', $rule->id)
                    ->update(['sort' => $next]);
            }
        }
    }

    public function down(): void
    {
        // Penomoran ulang per komponen bersifat satu arah dan tidak menghapus data.
    }
};
