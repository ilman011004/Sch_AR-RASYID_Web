<?php

namespace Tests\Feature;

use App\Models\Registration;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentParent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminStudentAndParentTest extends TestCase
{
    use RefreshDatabase;

    private function seedEnvironment(): array
    {
        $foundation = School::create([
            'slug' => 'yayasan',
            'name' => 'Yayasan AR-Rasyid',
            'level' => 'yayasan',
            'sort' => 0,
            'is_active' => true,
            'primary_color' => '#0f766e',
        ]);

        $sd = School::create([
            'slug' => 'sd',
            'name' => 'SD Islam Terpadu',
            'level' => 'sd',
            'sort' => 1,
            'is_active' => true,
            'primary_color' => '#0f766e',
        ]);

        $smp = School::create([
            'slug' => 'smp',
            'name' => 'SMP Islam Terpadu',
            'level' => 'smp',
            'sort' => 2,
            'is_active' => true,
            'primary_color' => '#0f766e',
        ]);

        $super = User::factory()->create([
            'name' => 'Super Admin',
            'role' => 'super_admin',
            'school_id' => null,
            'is_active' => true,
        ]);

        $adminSd = User::factory()->create([
            'name' => 'Admin SD',
            'role' => 'admin',
            'school_id' => $sd->id,
            'is_active' => true,
        ]);

        $adminSmp = User::factory()->create([
            'name' => 'Admin SMP',
            'role' => 'admin',
            'school_id' => $smp->id,
            'is_active' => true,
        ]);

        $operatorSd = User::factory()->create([
            'name' => 'Operator SD',
            'role' => 'operator',
            'school_id' => $sd->id,
            'is_active' => true,
        ]);

        $parentAccount = User::factory()->create([
            'name' => 'Akun Orang Tua',
            'email' => 'ortu.budi@test.local',
            'role' => 'parent',
            'school_id' => null,
            'is_active' => true,
        ]);

        return compact('foundation', 'sd', 'smp', 'super', 'adminSd', 'adminSmp', 'operatorSd', 'parentAccount');
    }

    public function test_accepting_ppdb_auto_syncs_student_and_deduplicates_parent_for_siblings(): void
    {
        Storage::fake('local');

        ['sd' => $sd, 'adminSd' => $admin, 'parentAccount' => $parentUser] = $this->seedEnvironment();

        $photoFile = UploadedFile::fake()->image('anak1.jpg', 400, 500);
        $storedPpdbPhoto = $photoFile->store('ppdb/'.$sd->id, 'local');

        $reg1 = Registration::create([
            'school_id' => $sd->id,
            'user_id' => $parentUser->id,
            'year' => 2026,
            'seq' => 1,
            'reg_number' => 'PPDB-2026-SD-0001',
            'student_name' => 'Ahmad Rayyan',
            'nik' => '6310010101190001',
            'gender' => 'L',
            'birth_place' => 'Batulicin',
            'birth_date' => '2019-01-01',
            'religion' => 'Islam',
            'address' => 'Jl. Transmigrasi No. 10',
            'previous_school' => 'TK Ar-Rasyid',
            'parent_name' => 'Budi Hartono',
            'parent_phone' => '081234567890',
            'parent_email' => 'ortu.budi@test.local',
            'parent_job' => 'Wiraswasta',
            'doc_photo' => $storedPpdbPhoto,
            'stage' => 3,
            'interview_at' => now(),
            'interview_place' => 'Ruang KS',
            'status' => 'diproses',
            'custom_fields' => [
                'f_father_name' => ['label' => 'Nama Lengkap', 'section' => 'Data Ayah', 'type' => 'text', 'value' => 'Budi Hartono'],
                'f_father_nik' => ['label' => 'NIK', 'section' => 'Data Ayah', 'type' => 'number', 'value' => '6310010101850001'],
                'f_father_job' => ['label' => 'Pekerjaan', 'section' => 'Data Ayah', 'type' => 'text', 'value' => 'Wiraswasta'],
                'f_father_edu' => ['label' => 'Pendidikan Terakhir', 'section' => 'Data Ayah', 'type' => 'select', 'value' => 'S1 / D4'],
                'f_father_income' => ['label' => 'Penghasilan per Bulan', 'section' => 'Data Ayah', 'type' => 'select', 'value' => 'Rp 5.000.000 - Rp 10.000.000'],
                'f_mother_name' => ['label' => 'Nama Lengkap', 'section' => 'Data Ibu', 'type' => 'text', 'value' => 'Siti Aminah'],
                'f_mother_job' => ['label' => 'Pekerjaan', 'section' => 'Data Ibu', 'type' => 'text', 'value' => 'Guru'],
                'f_parent_phone' => ['label' => 'Nomor HP / WhatsApp Aktif', 'section' => 'Kontak yang Dapat Dihubungi', 'type' => 'text', 'value' => '081234567890'],
                'f_parent_email' => ['label' => 'Email', 'section' => 'Kontak yang Dapat Dihubungi', 'type' => 'text', 'value' => 'ortu.budi@test.local'],
            ],
        ]);

        // Terima pendaftar pertama -> otomatis buat Student + StudentParent + salin foto
        $this->actingAs($admin)
            ->put(route('admin.ppdb.update', $reg1->id), [
                'action' => 'finish',
                'result' => 'diterima',
            ])
            ->assertRedirect();

        $this->assertSame(1, StudentParent::count());
        $this->assertSame(1, Student::count());

        $parent = StudentParent::firstOrFail();
        $student1 = Student::firstOrFail();

        $this->assertSame('Budi Hartono', $parent->father_name);
        $this->assertSame('Siti Aminah', $parent->mother_name);
        $this->assertSame('S1 / D4', $parent->father_education);
        $this->assertSame('081234567890', $parent->phone);
        $this->assertSame($parentUser->id, $parent->user_id);

        $this->assertSame('Ahmad Rayyan', $student1->name);
        $this->assertSame($parent->id, $student1->student_parent_id);
        $this->assertSame($reg1->id, $student1->registration_id);
        $this->assertSame(2026, $student1->entry_year);
        $this->assertSame('aktif', $student1->status);
        $this->assertNotNull($student1->photo);
        Storage::disk('local')->assertExists($student1->photo);

        // Pendaftar kedua (adik dari orang tua yang sama) juga diterima -> orang tua TIDAK dobel
        $reg2 = Registration::create([
            'school_id' => $sd->id,
            'user_id' => $parentUser->id,
            'year' => 2026,
            'seq' => 2,
            'reg_number' => 'PPDB-2026-SD-0002',
            'student_name' => 'Aisyah Zahra',
            'gender' => 'P',
            'birth_place' => 'Batulicin',
            'birth_date' => '2020-04-12',
            'address' => 'Jl. Transmigrasi No. 10',
            'parent_name' => 'Budi Hartono',
            'parent_phone' => '081234567890',
            'parent_email' => 'ortu.budi@test.local',
            'stage' => 3,
            'interview_at' => now(),
            'interview_place' => 'Ruang KS',
            'status' => 'diproses',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.ppdb.update', $reg2->id), [
                'action' => 'finish',
                'result' => 'diterima',
            ])
            ->assertRedirect();

        $this->assertSame(1, StudentParent::count());
        $this->assertSame(2, Student::count());
        $this->assertSame(2, $parent->fresh()->students()->count());

        // Sinkron ulang manual bersifat idempoten (tidak membuat duplikat)
        $this->actingAs($admin)
            ->post(route('admin.ppdb.sync-student', $reg1->id))
            ->assertRedirect();
        $this->assertSame(2, Student::count());
    }

    public function test_bulk_sync_imports_previously_accepted_registrations(): void
    {
        ['sd' => $sd, 'adminSd' => $admin] = $this->seedEnvironment();

        // Pendaftar lama yang sudah terlanjur berstatus "diterima" sebelum fitur ini ada
        Registration::create([
            'school_id' => $sd->id,
            'year' => 2025,
            'seq' => 1,
            'reg_number' => 'PPDB-2025-SD-0001',
            'student_name' => 'Farhan Maulana',
            'gender' => 'L',
            'birth_place' => 'Batulicin',
            'birth_date' => '2018-02-02',
            'address' => 'Jl. Raya 1',
            'parent_name' => 'Hendra',
            'parent_phone' => '081300001111',
            'stage' => 4,
            'status' => 'diterima',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.students.index'))
            ->assertOk()
            ->assertSee('Sinkron PPDB Diterima (1)');

        $this->actingAs($admin)
            ->post(route('admin.students.sync-ppdb'))
            ->assertRedirect(route('admin.students.index'));

        $this->assertDatabaseHas('students', [
            'school_id' => $sd->id,
            'name' => 'Farhan Maulana',
            'entry_year' => 2025,
            'status' => 'aktif',
        ]);
        $this->assertDatabaseHas('student_parents', [
            'school_id' => $sd->id,
            'father_name' => 'Hendra',
            'phone' => '081300001111',
        ]);
    }

    public function test_student_and_parent_full_crud_table_filters_sorting_and_csv_export(): void
    {
        Storage::fake('local');

        ['sd' => $sd, 'adminSd' => $admin] = $this->seedEnvironment();

        // 1. Tambah siswa manual sekaligus buat orang tua baru dalam satu form
        $this->actingAs($admin)
            ->post(route('admin.students.store'), [
                'nis' => '2026002',
                'nisn' => '0012345678',
                'name' => 'Zaki Pratama',
                'gender' => 'L',
                'class_name' => '1B',
                'entry_year' => 2026,
                'status' => 'aktif',
                'address' => 'Jl. Mawar',
                'photo' => UploadedFile::fake()->image('zaki.jpg', 300, 400),
                'parent_mode' => 'new',
                'new_father_name' => 'Yusuf Ibrahim',
                'new_father_job' => 'Pegawai Swasta',
                'new_mother_name' => 'Nadia Putri',
                'new_phone' => '085211112222',
                'new_email' => 'yusuf@test.local',
            ])
            ->assertRedirect(route('admin.students.index'));

        $studentZaki = Student::where('name', 'Zaki Pratama')->firstOrFail();
        $parentYusuf = StudentParent::where('father_name', 'Yusuf Ibrahim')->firstOrFail();

        $this->assertSame($parentYusuf->id, $studentZaki->student_parent_id);
        $this->assertNotNull($studentZaki->photo);
        Storage::disk('local')->assertExists($studentZaki->photo);

        // Pas foto privat dapat diakses oleh admin sekolah sendiri
        $this->actingAs($admin)
            ->get(route('admin.students.photo', $studentZaki->id))
            ->assertOk();

        // 2. Tambah orang tua kedua via CRUD Data Orang Tua, lalu tambah siswa yang tertaut ke ortu itu
        $this->actingAs($admin)
            ->post(route('admin.parents.store'), [
                'father_name' => 'Ahmad Dahlan',
                'father_job' => 'Petani',
                'mother_name' => 'Aminah',
                'phone' => '081199998888',
                'email' => 'ahmad@test.local',
            ])
            ->assertRedirect(route('admin.parents.index'));

        $parentAhmad = StudentParent::where('father_name', 'Ahmad Dahlan')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.students.store'), [
                'nis' => '2026001',
                'name' => 'Budi Santoso',
                'gender' => 'L',
                'class_name' => '1A',
                'entry_year' => 2025,
                'status' => 'lulus',
                'parent_mode' => 'existing',
                'student_parent_id' => $parentAhmad->id,
            ])
            ->assertRedirect(route('admin.students.index'));

        $studentBudi = Student::where('name', 'Budi Santoso')->firstOrFail();

        // 3. Sortir & filter tabel Data Siswa
        $this->actingAs($admin)
            ->get(route('admin.students.index', ['sort' => 'name', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['Budi Santoso', 'Zaki Pratama']);

        $this->actingAs($admin)
            ->get(route('admin.students.index', ['sort' => 'name', 'dir' => 'desc']))
            ->assertOk()
            ->assertSeeInOrder(['Zaki Pratama', 'Budi Santoso']);

        $this->actingAs($admin)
            ->get(route('admin.students.index', ['class_name' => '1B', 'status' => 'aktif']))
            ->assertOk()
            ->assertSee('Zaki Pratama')
            ->assertDontSee('Budi Santoso');

        // Ekspor CSV siswa mengikuti filter & sortir
        $studentCsv = $this->actingAs($admin)
            ->get(route('admin.students.export', ['sort' => 'nis', 'dir' => 'asc']))
            ->assertOk()
            ->streamedContent();
        $this->assertLessThan(strpos($studentCsv, 'Zaki Pratama'), strpos($studentCsv, 'Budi Santoso'));

        // 4. Sortir, filter, edit, & ekspor CSV Data Orang Tua
        $this->actingAs($admin)
            ->get(route('admin.parents.index', ['sort' => 'father_name', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['Ahmad Dahlan', 'Yusuf Ibrahim']);

        $this->actingAs($admin)
            ->get(route('admin.parents.index', ['student_name' => 'Zaki']))
            ->assertOk()
            ->assertSee('Yusuf Ibrahim')
            ->assertDontSee('Ahmad Dahlan');

        $this->actingAs($admin)
            ->put(route('admin.parents.update', $parentAhmad->id), [
                'father_name' => 'Ahmad Dahlan, S.Ag',
                'mother_name' => 'Aminah',
                'phone' => '081199997777',
            ])
            ->assertRedirect(route('admin.parents.index'));
        $this->assertSame('Ahmad Dahlan, S.Ag', $parentAhmad->fresh()->father_name);

        $parentCsv = $this->actingAs($admin)
            ->get(route('admin.parents.export'))
            ->assertOk()
            ->streamedContent();
        $this->assertStringContainsString('Zaki Pratama (1B)', $parentCsv);

        // 5. Edit & hapus siswa (foto terhapus, data orang tua tetap aman)
        $oldPhoto = $studentZaki->photo;
        $this->actingAs($admin)
            ->post(route('admin.students.update', $studentZaki->id), [
                'nis' => '2026002',
                'name' => 'Zaki Pratama Putra',
                'gender' => 'L',
                'class_name' => '2B',
                'entry_year' => 2026,
                'status' => 'aktif',
                'parent_mode' => 'existing',
                'student_parent_id' => $parentYusuf->id,
            ])
            ->assertRedirect(route('admin.students.index'));
        $this->assertSame('2B', $studentZaki->fresh()->class_name);

        $this->actingAs($admin)
            ->delete(route('admin.students.destroy', $studentZaki->id))
            ->assertRedirect(route('admin.students.index'));

        $this->assertDatabaseMissing('students', ['id' => $studentZaki->id]);
        Storage::disk('local')->assertMissing($oldPhoto);
        $this->assertDatabaseHas('student_parents', ['id' => $parentYusuf->id]);

        // Hapus orang tua -> siswa yang tertaut tetap ada dengan student_parent_id = null
        $this->actingAs($admin)
            ->delete(route('admin.parents.destroy', $parentAhmad->id))
            ->assertRedirect(route('admin.parents.index'));
        $this->assertNull($studentBudi->fresh()->student_parent_id);
    }

    public function test_school_isolation_foundation_guard_and_homepage_active_student_stat(): void
    {
        ['foundation' => $foundation, 'sd' => $sd, 'smp' => $smp, 'super' => $super, 'adminSd' => $adminSd, 'adminSmp' => $adminSmp, 'operatorSd' => $operatorSd] = $this->seedEnvironment();

        $sdStudent = Student::create([
            'school_id' => $sd->id,
            'name' => 'Siswa Aktif SD 1',
            'gender' => 'L',
            'status' => 'aktif',
        ]);
        Student::create([
            'school_id' => $sd->id,
            'name' => 'Siswa Aktif SD 2',
            'gender' => 'P',
            'status' => 'aktif',
        ]);
        Student::create([
            'school_id' => $sd->id,
            'name' => 'Alumni SD',
            'gender' => 'L',
            'status' => 'lulus',
        ]);

        // Admin SMP tidak bisa membuka/mengedit siswa milik SD
        $this->actingAs($adminSmp)
            ->get(route('admin.students.edit', $sdStudent->id))
            ->assertNotFound();

        // Operator tidak memiliki izin ke Data Siswa & Orang Tua
        $this->actingAs($operatorSd)
            ->get(route('admin.students.index'))
            ->assertForbidden();
        $this->actingAs($operatorSd)
            ->get(route('admin.parents.index'))
            ->assertForbidden();

        // Super admin saat mengelola Yayasan diarahkan ke dashboard dengan pesan jelas
        $this->actingAs($super)
            ->withSession(['admin_school_id' => $foundation->id])
            ->get(route('admin.students.index'))
            ->assertRedirect(route('admin.dashboard'));

        // Beranda publik otomatis menghitung 2 siswa aktif (tidak termasuk yang lulus) saat stat_students kosong
        $response = $this->get(route('home', $sd))->assertOk();
        $stats = $response->viewData('stats');
        $this->assertSame(2, $stats['Siswa aktif']);
    }
}
