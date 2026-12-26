<?php

use App\Models\School;
use App\Support\DefaultSmpSurahs;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_surahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->string('grade', 60);
            $table->string('semester', 40);
            $table->unsignedSmallInteger('surah_number');
            $table->string('name', 120);
            $table->string('arabic_name', 120)->nullable();
            $table->string('meaning', 180)->nullable();
            $table->string('juz', 30)->nullable();
            $table->unsignedSmallInteger('ayat_count')->nullable();
            $table->longText('verses_text')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('sort')->default(1);
            $table->timestamps();

            $table->index(['school_id', 'grade', 'semester', 'sort']);
        });

        // Isi otomatis data bawaan khusus jenjang SMP (PAUD, SD, SMA disiapkan kosong untuk diisi masing-masing)
        if (Schema::hasTable('schools')) {
            $smpIds = School::where(function ($q) {
                $q->whereRaw('LOWER(level) = ?', ['smp'])
                    ->orWhereRaw('LOWER(slug) = ?', ['smp']);
            })->pluck('id');

            foreach ($smpIds as $schoolId) {
                DefaultSmpSurahs::seedForSchool((int) $schoolId);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('school_surahs');
    }
};
