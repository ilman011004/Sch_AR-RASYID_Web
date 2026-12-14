<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_parents', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // Data Ayah (sesuai inti formulir PPDB)
            $t->string('father_name', 150)->nullable();
            $t->string('father_nik', 20)->nullable();
            $t->string('father_job', 150)->nullable();
            $t->string('father_education', 60)->nullable();
            $t->string('father_income', 80)->nullable();

            // Data Ibu (sesuai inti formulir PPDB)
            $t->string('mother_name', 150)->nullable();
            $t->string('mother_nik', 20)->nullable();
            $t->string('mother_job', 150)->nullable();
            $t->string('mother_education', 60)->nullable();
            $t->string('mother_income', 80)->nullable();

            // Data Wali (opsional)
            $t->string('guardian_name', 150)->nullable();
            $t->string('guardian_relation', 80)->nullable();
            $t->string('guardian_job', 150)->nullable();

            // Kontak & Alamat
            $t->string('phone', 30)->nullable();
            $t->string('email', 150)->nullable();
            $t->text('address')->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();

            $t->index(['school_id', 'user_id']);
            $t->index(['school_id', 'phone']);
            $t->index(['school_id', 'email']);
        });

        Schema::create('students', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_id')->constrained()->cascadeOnDelete();
            $t->foreignId('student_parent_id')->nullable()->constrained('student_parents')->nullOnDelete();
            $t->foreignId('registration_id')->nullable()->unique()->constrained('registrations')->nullOnDelete();

            // Identitas sekolah
            $t->string('nis', 30)->nullable();
            $t->string('nisn', 20)->nullable();
            $t->string('class_name', 50)->nullable();
            $t->unsignedSmallInteger('entry_year')->nullable();
            $t->string('status', 20)->default('aktif'); // aktif | lulus | pindah | nonaktif

            // Identitas siswa (sesuai inti formulir PPDB)
            $t->string('name', 150);
            $t->string('nik', 20)->nullable();
            $t->string('gender', 1)->default('L'); // L | P
            $t->string('birth_place', 100)->nullable();
            $t->date('birth_date')->nullable();
            $t->string('religion', 30)->nullable();
            $t->text('address')->nullable();
            $t->string('previous_school', 150)->nullable();
            $t->string('photo')->nullable(); // disimpan di disk privat (local)
            $t->text('notes')->nullable();
            $t->timestamps();

            $t->index(['school_id', 'status']);
            $t->index(['school_id', 'entry_year']);
            $t->index(['school_id', 'class_name']);
            $t->index('student_parent_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
        Schema::dropIfExists('student_parents');
    }
};
