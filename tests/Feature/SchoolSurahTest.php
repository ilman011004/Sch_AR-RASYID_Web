<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\SchoolSurah;
use App\Models\User;
use App\Support\DefaultSmpSurahs;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolSurahTest extends TestCase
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
            'name' => 'SD Islam Terpadu Ar-Rasyid',
            'level' => 'sd',
            'sort' => 2,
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

        return compact('foundation', 'sd', 'smp', 'super', 'adminSmp', 'adminSd', 'operatorSmp');
    }

    public function test_public_hafalan_surah_menu_below_ekstrakurikuler_with_smp_data_and_clean_empty_state_for_other_jenjang(): void
    {
        ['smp' => $smp, 'sd' => $sd] = $this->seedEnvironment();

        $inserted = DefaultSmpSurahs::seedForSchool($smp->id);
        $this->assertSame(49, $inserted);

        // Semua 49 surah SMP punya teks ayat Arab dan urutan mulai dari 1 per (Kelas, Semester)
        $this->assertSame(49, SchoolSurah::where('school_id', $smp->id)->whereNotNull('verses_text')->count());
        $this->assertSame(23, SchoolSurah::where('school_id', $smp->id)->where('grade', 'Kelas VII')->where('semester', 'Semester Ganjil')->max('sort'));
        $this->assertSame(10, SchoolSurah::where('school_id', $smp->id)->where('grade', 'Kelas VII')->where('semester', 'Semester Genap')->max('sort'));
        $this->assertSame(5, SchoolSurah::where('school_id', $smp->id)->where('grade', 'Kelas VIII')->where('semester', 'Semester Ganjil')->max('sort'));
        $this->assertSame(4, SchoolSurah::where('school_id', $smp->id)->where('grade', 'Kelas VIII')->where('semester', 'Semester Genap')->max('sort'));
        $this->assertSame(4, SchoolSurah::where('school_id', $smp->id)->where('grade', 'Kelas IX')->where('semester', 'Semester Ganjil')->max('sort'));
        $this->assertSame(3, SchoolSurah::where('school_id', $smp->id)->where('grade', 'Kelas IX')->where('semester', 'Semester Genap')->max('sort'));

        // Halaman SMP: menu Hafalan Surah tepat di bawah Ekstrakurikuler + daftar surah lengkap urut Kelas VII -> IX
        $this->get(route('programs', ['school' => $smp, 'page' => 'hafalan-surah']))
            ->assertOk()
            ->assertSeeInOrder(['Program Unggulan', 'Kurikulum', 'Ekstrakurikuler', 'Hafalan Surah'])
            ->assertSee('Program Tahfidz')
            ->assertSee('Target Hafalan Al-Qur\'an', false)
            ->assertSeeInOrder(['Kelas VII', 'Kelas VIII', 'Kelas IX'])
            ->assertSee('Al-Fatihah')
            ->assertSee('Adh-Duha')
            ->assertSee('Al-Muthaffifin')
            ->assertSee("An-Naba'")
            ->assertSee('Al-Mulk')
            ->assertSee('Nuh')
            ->assertSee('Al-Mursalat')
            ->assertSee('Baca Penuh')
            ->assertSee('Mode Hafalan');

        // Halaman SD (belum diisi): tetap 200 OK dengan pesan rapi & menu tetap ada
        $this->get(route('programs', ['school' => $sd, 'page' => 'hafalan-surah']))
            ->assertOk()
            ->assertSeeInOrder(['Program Unggulan', 'Kurikulum', 'Ekstrakurikuler', 'Hafalan Surah'])
            ->assertSee('Target Hafalan Surah Sedang Disiapkan');

        // Yayasan tidak punya halaman /program-akademik/hafalan-surah
        $this->get('/program-akademik/hafalan-surah')->assertNotFound();
    }

    public function test_admin_can_crud_filter_sort_auto_number_and_export_surahs(): void
    {
        ['smp' => $smp, 'sd' => $sd, 'adminSmp' => $adminSmp, 'adminSd' => $adminSd, 'operatorSmp' => $operatorSmp, 'super' => $super, 'foundation' => $foundation] = $this->seedEnvironment();

        // 1. Muat template bawaan SMP (idempoten)
        $this->actingAs($adminSmp)
            ->post(route('admin.surahs.load-template'))
            ->assertRedirect(route('admin.surahs.index'));
        $this->assertSame(49, SchoolSurah::where('school_id', $smp->id)->count());

        $this->actingAs($adminSmp)
            ->post(route('admin.surahs.load-template'))
            ->assertRedirect(route('admin.surahs.index'));
        $this->assertSame(49, SchoolSurah::where('school_id', $smp->id)->count());

        // 2. Halaman tambah otomatis menyarankan urutan berikutnya per Kelas & Semester
        $this->actingAs($adminSmp)
            ->get(route('admin.surahs.create', ['grade' => 'Kelas VII', 'semester' => 'Semester Genap']))
            ->assertOk()
            ->assertSee('value="11"', false);

        // 3. Admin SD tambah surah tanpa isi urutan -> otomatis 1, lalu 2, lalu semester beda mulai dari 1 lagi
        $this->actingAs($adminSd)
            ->post(route('admin.surahs.store'), [
                'grade' => 'Kelas I',
                'semester' => 'Semester Ganjil',
                'surah_number' => 114,
                'name' => 'An-Nas',
                'arabic_name' => 'الناس',
                'meaning' => 'Manusia',
                'juz' => 'Juz 30',
                'ayat_count' => 6,
                'verses_text' => "قُلۡ أَعُوذُ بِرَبِّ ٱلنَّاسِ ١",
                'sort' => '',
            ])
            ->assertRedirect(route('admin.surahs.index'));

        $sdFirst = SchoolSurah::where('school_id', $sd->id)->where('name', 'An-Nas')->firstOrFail();
        $this->assertSame(1, $sdFirst->sort);

        $this->actingAs($adminSd)
            ->post(route('admin.surahs.store'), [
                'grade' => 'Kelas I',
                'semester' => 'Semester Ganjil',
                'surah_number' => 113,
                'name' => 'Al-Falaq',
                'juz' => 'Juz 30',
                'ayat_count' => 5,
                'sort' => '',
            ])
            ->assertRedirect(route('admin.surahs.index'));

        $this->assertSame(2, SchoolSurah::where('school_id', $sd->id)->where('name', 'Al-Falaq')->value('sort'));

        $this->actingAs($adminSd)
            ->post(route('admin.surahs.store'), [
                'grade' => 'Kelas I',
                'semester' => 'Semester Genap',
                'surah_number' => 112,
                'name' => 'Al-Ikhlas',
                'juz' => 'Juz 30',
                'ayat_count' => 4,
                'sort' => '',
            ])
            ->assertRedirect(route('admin.surahs.index'));

        $this->assertSame(1, SchoolSurah::where('school_id', $sd->id)->where('name', 'Al-Ikhlas')->value('sort'));

        // 4. Filter, sortir, ubah, dan ekspor CSV di Admin SMP
        $this->actingAs($adminSmp)
            ->get(route('admin.surahs.index', ['grade' => 'Kelas VIII', 'semester' => 'Semester Genap', 'num_min' => '67', 'num_max' => '70']))
            ->assertOk()
            ->assertSee('Al-Mulk')
            ->assertDontSee('Al-Fatihah');

        $this->actingAs($adminSmp)
            ->get(route('admin.surahs.index', ['sort' => 'surah_number', 'dir' => 'desc']))
            ->assertOk()
            ->assertSee('An-Nas');

        $alMulk = SchoolSurah::where('school_id', $smp->id)->where('surah_number', 67)->firstOrFail();
        $this->actingAs($adminSmp)
            ->get(route('admin.surahs.edit', $alMulk->id))
            ->assertOk()
            ->assertSee('Al-Mulk');

        $this->actingAs($adminSmp)
            ->put(route('admin.surahs.update', $alMulk->id), [
                'grade' => 'Kelas VIII',
                'semester' => 'Semester Genap',
                'surah_number' => 67,
                'name' => 'Al-Mulk',
                'arabic_name' => 'الملك',
                'meaning' => 'Kerajaan',
                'juz' => 'Juz 29',
                'ayat_count' => 30,
                'notes' => 'Target utama semester genap',
                'sort' => 1,
            ])
            ->assertRedirect(route('admin.surahs.index'));

        $this->assertSame('Target utama semester genap', $alMulk->fresh()->notes);

        $csv = $this->actingAs($adminSmp)
            ->get(route('admin.surahs.export', ['grade' => 'Kelas VIII', 'semester' => 'Semester Genap']))
            ->assertOk()
            ->streamedContent();
        $this->assertStringContainsString('Al-Mulk', $csv);
        $this->assertStringNotContainsString('Al-Fatihah', $csv);

        // 5. Isolasi sekolah, izin peran, dan penjagaan Yayasan
        $this->actingAs($adminSd)
            ->get(route('admin.surahs.edit', $alMulk->id))
            ->assertNotFound();

        $this->actingAs($operatorSmp)
            ->get(route('admin.surahs.index'))
            ->assertForbidden();

        $this->actingAs($super)
            ->withSession(['admin_school_id' => $foundation->id])
            ->get(route('admin.surahs.index'))
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($super)
            ->withSession(['admin_school_id' => $smp->id])
            ->get(route('admin.surahs.index'))
            ->assertOk()
            ->assertSee('Hafalan Surah');

        // 6. Hapus surah
        $this->actingAs($adminSd)
            ->delete(route('admin.surahs.destroy', $sdFirst->id))
            ->assertRedirect(route('admin.surahs.index'));
        $this->assertDatabaseMissing('school_surahs', ['id' => $sdFirst->id]);
    }
}
