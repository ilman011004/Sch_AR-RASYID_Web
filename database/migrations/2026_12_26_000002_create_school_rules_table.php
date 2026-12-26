<?php

use App\Support\DefaultSchoolRules;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_rules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->constrained()->cascadeOnDelete();
            $t->string('component', 100);
            $t->string('category', 150);
            $t->text('violation');
            $t->unsignedSmallInteger('score')->default(0);
            $t->text('sanction');
            $t->unsignedSmallInteger('sort')->default(0);
            $t->timestamps();

            $t->index(['school_id', 'component', 'sort']);
        });

        // Isi otomatis data bawaan tata tertib khusus jenjang SMP (jenjang lain diisi masing-masing).
        if (Schema::hasTable('schools')) {
            $smpIds = DB::table('schools')
                ->where(function ($q) {
                    $q->whereRaw('LOWER(level) = ?', ['smp'])
                        ->orWhereRaw('LOWER(slug) = ?', ['smp']);
                })
                ->pluck('id');

            foreach ($smpIds as $schoolId) {
                DefaultSchoolRules::seedForSchool((int) $schoolId);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('school_rules');
    }
};
