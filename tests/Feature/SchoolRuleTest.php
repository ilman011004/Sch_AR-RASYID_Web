<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\SchoolRule;
use App\Models\User;
use App\Support\DefaultSchoolRules;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolRuleTest extends TestCase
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

        $smp = School::create([
            'slug' => 'smp',
            'name' => 'SMP Islam Terpadu Ar-Rasyid',
            'level' => 'smp',
            'sort' => 3,
            'is_active' => true,
            'primary_color' => '#0f766e',
        ]);

        $sd = School::create([
            'slug' => 'sd',
            'name' => 'SD Islam Terpadu Ar-Rasyid',
            'level' => 'sd',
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

        $adminSmp = User::factory()->create([
            'name' => 'Admin SMP',
            'role' => 'admin',
            'school_id' => $smp->id,
            'is_active' => true,
        ]);

        $adminSd = User::factory()->create([
            'name' => 'Admin SD',
            'role' => 'admin',
            'school_id' => $sd->id,
            'is_active' => true,
        ]);

        $operatorSmp = User::factory()->create([
            'name' => 'Operator SMP',
            'role' => 'operator',
            'school_id' => $smp->id,
            'is_active' => true,
        ]);

        return compact('foundation', 'smp', 'sd', 'super', 'adminSmp', 'adminSd', 'operatorSmp');
    }

    public function test_public_tata_tertib_exists_per_jenjang_below_pegawai_and_not_on_yayasan(): void
    {
        ['smp' => $smp] = $this->seedEnvironment();

        $inserted = DefaultSchoolRules::seedForSchool($smp->id);
        $this->assertSame(130, $inserted);

        // Urutan dihitung per komponen mulai dari 1
        $this->assertSame(1, SchoolRule::where('school_id', $smp->id)->where('component', 'Kedisiplinan')->min('sort'));
        $this->assertSame(12, SchoolRule::where('school_id', $smp->id)->where('component', 'Kedisiplinan')->max('sort'));
        $this->assertSame(1, SchoolRule::where('school_id', $smp->id)->where('component', 'Kerapian')->min('sort'));
        $this->assertSame(26, SchoolRule::where('school_id', $smp->id)->where('component', 'Kerapian')->max('sort'));
        $this->assertSame(1, SchoolRule::where('school_id', $smp->id)->where('component', 'Akhlak dan Perilaku')->min('sort'));
        $this->assertSame(83, SchoolRule::where('school_id', $smp->id)->where('component', 'Akhlak dan Perilaku')->max('sort'));
        $this->assertSame(1, SchoolRule::where('school_id', $smp->id)->where('component', 'Kebersihan')->min('sort'));
        $this->assertSame(9, SchoolRule::where('school_id', $smp->id)->where('component', 'Kebersihan')->max('sort'));

        // Situs jenjang: menu Tata Tertib tampil tepat di bawah Pegawai & isi 4 kategori urut baku
        $this->get(route('profile', ['school' => $smp, 'page' => 'tata-tertib']))
            ->assertOk()
            ->assertSeeInOrder(['Sejarah', 'Visi, Misi, dan Tujuan', 'Struktur Organisasi', 'Pegawai', 'Tata Tertib'])
            ->assertSeeInOrder(['Bagian 01', 'Kedisiplinan', 'Bagian 02', 'Kerapian', 'Bagian 03', 'Akhlak dan Perilaku', 'Bagian 04', 'Kebersihan'])
            ->assertSee('Pedoman Kesiswaan')
            ->assertSee('Daftar Bagian')
            ->assertSee('Kedisiplinan')
            ->assertSee('Kerapian')
            ->assertSee('Akhlak dan Perilaku')
            ->assertSee('Kebersihan')
            ->assertSee('Terlambat < 10 menit')
            ->assertSee('Membawa makanan selain roti')
            ->assertDontSee('Komponen Kedisiplinan')
            ->assertDontSee('Skala Poin Pelanggaran')
            ->assertDontSee('A++')
            ->assertDontSee('⏰')
            ->assertDontSee('👔');

        // Portal yayasan: tidak memiliki halaman /profil/tata-tertib dan tidak menampilkan menu Tata Tertib
        $this->get('/profil/tata-tertib')->assertNotFound();
        $this->get(route('portal'))
            ->assertOk()
            ->assertDontSee('Tata Tertib');
    }

    public function test_admin_can_crud_filter_sort_load_template_and_export_rules(): void
    {
        ['smp' => $smp, 'sd' => $sd, 'adminSmp' => $adminSmp, 'adminSd' => $adminSd, 'operatorSmp' => $operatorSmp, 'super' => $super, 'foundation' => $foundation] = $this->seedEnvironment();

        // 1. Muat template bawaan 1 klik
        $this->actingAs($adminSmp)
            ->post(route('admin.rules.load-template'))
            ->assertRedirect(route('admin.rules.index'));
        $this->assertSame(130, SchoolRule::where('school_id', $smp->id)->count());

        // Idempoten: klik lagi tidak menggandakan
        $this->actingAs($adminSmp)
            ->post(route('admin.rules.load-template'))
            ->assertRedirect(route('admin.rules.index'));
        $this->assertSame(130, SchoolRule::where('school_id', $smp->id)->count());

        // 2. Halaman form tambah & tambah aturan baru (Create) dengan urutan otomatis per komponen
        $this->actingAs($adminSmp)
            ->get(route('admin.rules.create', ['component' => 'Kerapian']))
            ->assertOk()
            ->assertSee('Tambah Aturan')
            ->assertSee('value="27"', false);

        // Komponen baru tanpa mengisi urutan -> otomatis mulai dari 1
        $this->actingAs($adminSmp)
            ->post(route('admin.rules.store'), [
                'component' => 'Ibadah',
                'category' => 'Tilawah',
                'violation' => 'Tidak membawa Al-Qur\'an saat jadwal tahfidz',
                'score' => 5,
                'sanction' => 'Membaca tilawah tambahan di perpustakaan',
                'sort' => '',
            ])
            ->assertRedirect(route('admin.rules.index'));

        $created = SchoolRule::where('school_id', $smp->id)->where('component', 'Ibadah')->firstOrFail();
        $this->assertSame(1, $created->sort);

        // Komponen yang sudah ada tanpa mengisi urutan -> otomatis lanjut dari angka terakhir komponen itu
        $this->actingAs($adminSmp)
            ->post(route('admin.rules.store'), [
                'component' => 'Kedisiplinan',
                'category' => 'Keterlambatan',
                'violation' => 'Contoh tambahan kedisiplinan',
                'score' => 4,
                'sanction' => 'Teguran lisan',
                'sort' => '',
            ])
            ->assertRedirect(route('admin.rules.index'));

        $addedKedisiplinan = SchoolRule::where('school_id', $smp->id)
            ->where('violation', 'Contoh tambahan kedisiplinan')
            ->firstOrFail();
        $this->assertSame(13, $addedKedisiplinan->sort);
        $addedKedisiplinan->delete();

        // Halaman form ubah (Edit)
        $this->actingAs($adminSmp)
            ->get(route('admin.rules.edit', $created->id))
            ->assertOk()
            ->assertSee('Tilawah');

        // 3. Filter & sortir di tabel admin (komponen, rentang skor termasuk 0, dan urutan)
        $this->actingAs($adminSmp)
            ->get(route('admin.rules.index', ['component' => 'Ibadah', 'score_min' => '0', 'score_max' => '10']))
            ->assertOk()
            ->assertSee('Tilawah')
            ->assertDontSee('Merampok');

        $this->actingAs($adminSmp)
            ->get(route('admin.rules.index', ['sort' => 'score', 'dir' => 'desc']))
            ->assertOk()
            ->assertSee('100');

        // 4. Ubah aturan (Update)
        $this->actingAs($adminSmp)
            ->put(route('admin.rules.update', $created->id), [
                'component' => 'Ibadah',
                'category' => 'Tahfidz',
                'violation' => 'Tidak membawa mushaf Al-Qur\'an',
                'score' => 8,
                'sanction' => 'Meminjam dan setoran tambahan',
                'sort' => 201,
            ])
            ->assertRedirect(route('admin.rules.index'));

        $created->refresh();
        $this->assertSame('Tahfidz', $created->category);
        $this->assertSame(8, $created->score);

        // 5. Ekspor CSV mengikuti filter aktif
        $csv = $this->actingAs($adminSmp)
            ->get(route('admin.rules.export', ['component' => 'Ibadah']))
            ->assertOk()
            ->streamedContent();
        $this->assertStringContainsString('Tidak membawa mushaf', $csv);
        $this->assertStringNotContainsString('Merampok', $csv);

        // 6. Isolasi sekolah, izin peran, dan penjagaan Yayasan
        $this->actingAs($adminSd)
            ->get(route('admin.rules.edit', $created->id))
            ->assertNotFound();

        $this->actingAs($operatorSmp)
            ->get(route('admin.rules.index'))
            ->assertForbidden();

        $this->actingAs($super)
            ->withSession(['admin_school_id' => $foundation->id])
            ->get(route('admin.rules.index'))
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($super)
            ->withSession(['admin_school_id' => $smp->id])
            ->get(route('admin.rules.index'))
            ->assertOk()
            ->assertSee('Tata Tertib');

        // 7. Hapus aturan (Delete)
        $this->actingAs($adminSmp)
            ->delete(route('admin.rules.destroy', $created->id))
            ->assertRedirect(route('admin.rules.index'));
        $this->assertDatabaseMissing('school_rules', ['id' => $created->id]);
    }
}
