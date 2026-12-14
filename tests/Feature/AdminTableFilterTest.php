<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Registration;
use App\Models\School;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTableFilterTest extends TestCase
{
    use RefreshDatabase;

    private function seedSchoolsAndUsers(): array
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
            'sort' => 2,
            'is_active' => true,
            'primary_color' => '#0f766e',
        ]);

        $paud = School::create([
            'slug' => 'paud',
            'name' => 'PAUD Ar-Rasyid',
            'level' => 'paud',
            'sort' => 0,
            'is_active' => true,
            'primary_color' => '#0f766e',
        ]);

        $sma = School::create([
            'slug' => 'sma',
            'name' => 'SMA Islam Terpadu',
            'level' => 'sma',
            'sort' => 5,
            'is_active' => false,
            'primary_color' => '#0f766e',
        ]);

        $super = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'super@test.local',
            'role' => 'super_admin',
            'school_id' => null,
            'is_active' => true,
        ]);

        $adminSd = User::factory()->create([
            'name' => 'Admin SD',
            'email' => 'admin-sd@test.local',
            'role' => 'admin',
            'school_id' => $sd->id,
            'is_active' => true,
        ]);

        return compact('foundation', 'sd', 'paud', 'sma', 'super', 'adminSd');
    }

    public function test_staff_table_supports_sorting_az_and_sort_order_range_from_zero(): void
    {
        ['sd' => $sd, 'adminSd' => $admin] = $this->seedSchoolsAndUsers();

        Staff::create([
            'school_id' => $sd->id,
            'name' => 'Zainal Abidin',
            'position' => 'Kepala Sekolah',
            'staff_group' => 'pendidik',
            'sort' => 0,
        ]);
        Staff::create([
            'school_id' => $sd->id,
            'name' => 'ahmad Fauzi',
            'position' => 'Guru Kelas 1',
            'staff_group' => 'pendidik',
            'sort' => 3,
        ]);
        Staff::create([
            'school_id' => $sd->id,
            'name' => 'Budi Santoso',
            'position' => 'Tata Usaha',
            'staff_group' => 'kependidikan',
            'sort' => 1,
        ]);
        Staff::create([
            'school_id' => $sd->id,
            'name' => 'Citra Dewi',
            'position' => 'Bendahara',
            'staff_group' => 'kependidikan',
            'sort' => 10,
        ]);

        // 1. Urut Nama A–Z (tidak peka huruf besar/kecil)
        $this->actingAs($admin)
            ->get(route('admin.resource.index', ['guru', 'sort' => 'name', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['ahmad Fauzi', 'Budi Santoso', 'Citra Dewi', 'Zainal Abidin']);

        // 2. Urut Nama Z–A
        $this->actingAs($admin)
            ->get(route('admin.resource.index', ['guru', 'sort' => 'name', 'dir' => 'desc']))
            ->assertOk()
            ->assertSeeInOrder(['Zainal Abidin', 'Citra Dewi', 'Budi Santoso', 'ahmad Fauzi']);

        // 3. Urut No Urut 0→9 dan 9→0
        $this->actingAs($admin)
            ->get(route('admin.resource.index', ['guru', 'sort' => 'sort', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['Zainal Abidin', 'Budi Santoso', 'ahmad Fauzi', 'Citra Dewi']);

        $this->actingAs($admin)
            ->get(route('admin.resource.index', ['guru', 'sort' => 'sort', 'dir' => 'desc']))
            ->assertOk()
            ->assertSeeInOrder(['Citra Dewi', 'ahmad Fauzi', 'Budi Santoso', 'Zainal Abidin']);

        // 4. Filter rentang urutan 0 sampai 3 (memastikan angka 0 dihitung)
        $this->actingAs($admin)
            ->get(route('admin.resource.index', ['guru', 'f_min' => ['sort' => '0'], 'f_max' => ['sort' => '3']]))
            ->assertOk()
            ->assertSee('Zainal Abidin')
            ->assertSee('Budi Santoso')
            ->assertSee('ahmad Fauzi')
            ->assertDontSee('Citra Dewi');

        // 5. Filter urutan tepat 0 (min=0, max=0)
        $this->actingAs($admin)
            ->get(route('admin.resource.index', ['guru', 'f_min' => ['sort' => '0'], 'f_max' => ['sort' => '0']]))
            ->assertOk()
            ->assertSee('Zainal Abidin')
            ->assertDontSee('Budi Santoso');

        // 6. Filter kolom Kelompok & Jabatan
        $this->actingAs($admin)
            ->get(route('admin.resource.index', ['guru', 'f' => ['staff_group' => 'kependidikan', 'position' => 'usaha']]))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Citra Dewi')
            ->assertDontSee('Zainal Abidin');

        // 7. Kolom sort tidak valid (proteksi SQL injection) jatuh kembali aman ke default
        $this->actingAs($admin)
            ->get(route('admin.resource.index', ['guru', 'sort' => 'id;DROP TABLE staff', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['Zainal Abidin', 'Budi Santoso', 'ahmad Fauzi', 'Citra Dewi']);

        // 8. Filter tanpa hasil tetap menampilkan tombol reset & filter kolom
        $this->actingAs($admin)
            ->get(route('admin.resource.index', ['guru', 'f' => ['name' => 'tidak-ada-nama-ini']]))
            ->assertOk()
            ->assertSee('Tidak Ada Data yang Cocok')
            ->assertSee('Reset Semua Filter');
    }

    public function test_posts_table_filters_and_sorts_nullable_published_at_safely(): void
    {
        ['sd' => $sd, 'adminSd' => $admin] = $this->seedSchoolsAndUsers();

        Post::create([
            'school_id' => $sd->id,
            'user_id' => $admin->id,
            'type' => 'berita',
            'title' => 'Ziarah Edukasi',
            'slug' => 'ziarah-edukasi',
            'body' => 'Isi berita 1',
            'status' => 'published',
            'published_at' => '2026-10-10 08:00:00',
        ]);
        Post::create([
            'school_id' => $sd->id,
            'user_id' => $admin->id,
            'type' => 'pengumuman',
            'title' => 'Agenda Libur',
            'slug' => 'agenda-libur',
            'body' => 'Isi pengumuman',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.resource.index', ['berita', 'sort' => 'title', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['Agenda Libur', 'Ziarah Edukasi']);

        $this->actingAs($admin)
            ->get(route('admin.resource.index', ['berita', 'f' => ['type' => 'pengumuman', 'status' => 'draft']]))
            ->assertOk()
            ->assertSee('Agenda Libur')
            ->assertDontSee('Ziarah Edukasi');

        $this->actingAs($admin)
            ->get(route('admin.resource.index', ['berita', 'sort' => 'published_at', 'dir' => 'desc']))
            ->assertOk()
            ->assertSeeInOrder(['Ziarah Edukasi', 'Agenda Libur']);
    }

    public function test_ppdb_table_sorts_and_filters_every_column_and_exports_matching_order(): void
    {
        ['sd' => $sd, 'adminSd' => $admin] = $this->seedSchoolsAndUsers();

        $r1 = Registration::create([
            'school_id' => $sd->id,
            'year' => 2026,
            'seq' => 1,
            'reg_number' => 'PPDB-2026-SD-0001',
            'student_name' => 'Zaki Pratama',
            'gender' => 'L',
            'birth_place' => 'Batulicin',
            'birth_date' => '2019-05-01',
            'address' => 'Jl. Merdeka',
            'parent_name' => 'Hendra Wijaya',
            'parent_phone' => '081111111111',
            'doc_birth_cert' => 'docs/a.pdf',
            'doc_family_card' => 'docs/b.pdf',
            'doc_photo' => 'docs/c.jpg',
            'docs_verified' => true,
            'stage' => 4,
            'status' => 'diterima',
        ]);

        $r2 = Registration::create([
            'school_id' => $sd->id,
            'year' => 2026,
            'seq' => 2,
            'reg_number' => 'PPDB-2026-SD-0002',
            'student_name' => 'aisyah Rahma',
            'gender' => 'P',
            'birth_place' => 'Batulicin',
            'birth_date' => '2019-08-12',
            'address' => 'Jl. Mawar',
            'parent_name' => 'Bambang',
            'parent_phone' => '082222222222',
            'doc_birth_cert' => 'docs/a2.pdf',
            'doc_family_card' => 'docs/b2.pdf',
            'doc_photo' => 'docs/c2.jpg',
            'docs_verified' => false,
            'stage' => 2,
            'status' => 'diproses',
        ]);

        $r3 = Registration::create([
            'school_id' => $sd->id,
            'year' => 2026,
            'seq' => 3,
            'reg_number' => 'PPDB-2026-SD-0003',
            'student_name' => 'Muhammad Rayyan',
            'gender' => 'L',
            'birth_place' => 'Batulicin',
            'birth_date' => '2019-03-10',
            'address' => 'Jl. Melati',
            'parent_name' => 'Dedi Kusuma',
            'parent_phone' => '083333333333',
            'doc_birth_cert' => null,
            'doc_family_card' => null,
            'doc_photo' => null,
            'docs_verified' => false,
            'stage' => 1,
            'status' => 'ditolak',
        ]);

        // Urut nama calon siswa A–Z
        $this->actingAs($admin)
            ->get(route('admin.ppdb.index', ['sort' => 'student_name', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['aisyah Rahma', 'Muhammad Rayyan', 'Zaki Pratama']);

        // Urut kode pendaftaran 0→9 dan 9→0
        $this->actingAs($admin)
            ->get(route('admin.ppdb.index', ['sort' => 'reg_number', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['PPDB-2026-SD-0001', 'PPDB-2026-SD-0002', 'PPDB-2026-SD-0003']);

        $this->actingAs($admin)
            ->get(route('admin.ppdb.index', ['sort' => 'reg_number', 'dir' => 'desc']))
            ->assertOk()
            ->assertSeeInOrder(['PPDB-2026-SD-0003', 'PPDB-2026-SD-0002', 'PPDB-2026-SD-0001']);

        // Urut tahap 1→4
        $this->actingAs($admin)
            ->get(route('admin.ppdb.index', ['sort' => 'stage', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['Muhammad Rayyan', 'aisyah Rahma', 'Zaki Pratama']);

        // Urut kelengkapan berkas (Lengkap dulu)
        $this->actingAs($admin)
            ->get(route('admin.ppdb.index', ['sort' => 'docs', 'dir' => 'desc']))
            ->assertOk()
            ->assertSeeInOrder(['Zaki Pratama', 'aisyah Rahma', 'Muhammad Rayyan']);

        // Filter kolom berkas: perlu_dicek, lengkap, kurang
        $this->actingAs($admin)
            ->get(route('admin.ppdb.index', ['docs' => 'perlu_dicek']))
            ->assertOk()
            ->assertSee('aisyah Rahma')
            ->assertDontSee('Zaki Pratama')
            ->assertDontSee('Muhammad Rayyan');

        $this->actingAs($admin)
            ->get(route('admin.ppdb.index', ['docs' => 'kurang']))
            ->assertOk()
            ->assertSee('Muhammad Rayyan')
            ->assertDontSee('Zaki Pratama');

        // Filter kolom nomor pendaftaran & nama orang tua / HP
        $this->actingAs($admin)
            ->get(route('admin.ppdb.index', ['reg_number' => '0002']))
            ->assertOk()
            ->assertSee('aisyah Rahma')
            ->assertDontSee('Zaki Pratama');

        $this->actingAs($admin)
            ->get(route('admin.ppdb.index', ['parent_name' => '083333333333']))
            ->assertOk()
            ->assertSee('Muhammad Rayyan')
            ->assertDontSee('Zaki Pratama');

        // Ekspor CSV mengikuti urutan sort kustom (A–Z)
        $csvResponse = $this->actingAs($admin)
            ->get(route('admin.ppdb.export', ['sort' => 'student_name', 'dir' => 'asc']));
        $csvResponse->assertOk();
        $csv = $csvResponse->streamedContent();
        $this->assertLessThan(strpos($csv, 'Zaki Pratama'), strpos($csv, 'aisyah Rahma'));
    }

    public function test_ppdb_all_table_sorts_by_school_and_filters_for_super_admin(): void
    {
        ['sd' => $sd, 'paud' => $paud, 'super' => $super] = $this->seedSchoolsAndUsers();

        Registration::create([
            'school_id' => $sd->id,
            'year' => 2026,
            'seq' => 1,
            'reg_number' => 'PPDB-2026-SD-0001',
            'student_name' => 'Budi SD',
            'gender' => 'L',
            'birth_place' => 'Batulicin',
            'birth_date' => '2019-01-01',
            'address' => 'Jl. A',
            'parent_name' => 'Pak Budi',
            'parent_phone' => '081100001111',
            'stage' => 1,
            'status' => 'diproses',
        ]);

        Registration::create([
            'school_id' => $paud->id,
            'year' => 2026,
            'seq' => 1,
            'reg_number' => 'PPDB-2026-PAUD-0001',
            'student_name' => 'Ani PAUD',
            'gender' => 'P',
            'birth_place' => 'Batulicin',
            'birth_date' => '2022-01-01',
            'address' => 'Jl. B',
            'parent_name' => 'Bu Ani',
            'parent_phone' => '081100002222',
            'stage' => 1,
            'status' => 'diproses',
        ]);

        $this->actingAs($super)
            ->get(route('admin.ppdb.all', ['sort' => 'school', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['Ani PAUD', 'Budi SD']);

        $this->actingAs($super)
            ->get(route('admin.ppdb.all', ['sort' => 'school', 'dir' => 'desc']))
            ->assertOk()
            ->assertSeeInOrder(['Budi SD', 'Ani PAUD']);
    }

    public function test_users_schools_and_messages_tables_support_sorting_and_filtering(): void
    {
        ['sd' => $sd, 'paud' => $paud, 'sma' => $sma, 'super' => $super, 'adminSd' => $adminSd] = $this->seedSchoolsAndUsers();

        User::factory()->create([
            'name' => 'Operator Nonaktif',
            'email' => 'op-nonaktif@test.local',
            'role' => 'operator',
            'school_id' => $paud->id,
            'is_active' => false,
        ]);

        // Akun Pengguna: urut nama A–Z dan filter status nonaktif
        $this->actingAs($super)
            ->get(route('admin.users.index', ['sort' => 'name', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['Admin SD', 'Operator Nonaktif', 'Super Admin']);

        $this->actingAs($super)
            ->get(route('admin.users.index', ['is_active' => '0']))
            ->assertOk()
            ->assertSee('Operator Nonaktif')
            ->assertSee('op-nonaktif@test.local')
            ->assertDontSee('super@test.local')
            ->assertDontSee('admin-sd@test.local');

        // Daftar Sekolah: urut urutan 0→9 dan filter rentang urutan 0–2
        $this->actingAs($super)
            ->get(route('admin.schools.index', ['sort' => 'sort', 'dir' => 'asc']))
            ->assertOk()
            ->assertSeeInOrder(['PAUD Ar-Rasyid', 'SD Islam Terpadu', 'SMA Islam Terpadu']);

        $schoolsFiltered = $this->actingAs($super)
            ->get(route('admin.schools.index', ['sort_min' => '0', 'sort_max' => '2']))
            ->assertOk();
        $schoolsFiltered->assertSee('2 Unit')
            ->assertSee('PAUD Ar-Rasyid')
            ->assertSee('SD Islam Terpadu')
            ->assertDontSee('sma (belum aktif)');

        // Pesan Masuk: filter status & urut nama A–Z
        ContactMessage::create([
            'school_id' => $sd->id,
            'name' => 'Zulfa',
            'email' => 'zulfa@test.local',
            'message' => 'Tanya jadwal',
            'is_read' => false,
        ]);
        ContactMessage::create([
            'school_id' => $sd->id,
            'name' => 'Andi',
            'email' => 'andi@test.local',
            'message' => 'Sudah dibaca',
            'is_read' => true,
        ]);

        $this->actingAs($adminSd)
            ->get(route('admin.messages.index', ['order' => 'name_asc']))
            ->assertOk()
            ->assertSeeInOrder(['Andi', 'Zulfa']);

        $this->actingAs($adminSd)
            ->get(route('admin.messages.index', ['status' => 'unread']))
            ->assertOk()
            ->assertSee('Zulfa')
            ->assertSee('zulfa@test.local')
            ->assertDontSee('andi@test.local');
    }
}
