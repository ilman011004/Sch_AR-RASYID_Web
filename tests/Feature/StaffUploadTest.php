<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StaffUploadTest extends TestCase
{
    use RefreshDatabase;

    private function createSchool(): School
    {
        return School::create([
            'slug' => 'sd',
            'name' => 'SD Islam Terpadu Ar-Rasyid',
            'level' => 'sd',
            'is_active' => true,
            'primary_color' => '#0f766e',
        ]);
    }

    public function test_admin_can_create_and_update_staff_photo_via_post_and_put(): void
    {
        Storage::fake('public');

        $school = $this->createSchool();
        $admin = User::factory()->create([
            'role' => 'admin',
            'school_id' => $school->id,
            'is_active' => true,
        ]);

        // 1. Tambah pegawai baru beserta foto
        $createResponse = $this->actingAs($admin)->post(route('admin.resource.store', 'guru'), [
            'name' => "Siti 'Aisyah, S.Pd.I.",
            'position' => 'Guru Kelas 1',
            'subject' => "Al-Qur'an Hadits",
            'staff_group' => 'pendidik',
            'sort' => 1,
            'photo' => UploadedFile::fake()->image('foto-1.jpg', 800, 1000),
        ]);

        $createResponse->assertRedirect(route('admin.resource.index', 'guru'));
        $staff = Staff::firstOrFail();
        $this->assertNotNull($staff->photo);
        Storage::disk('public')->assertExists($staff->photo);
        $oldPhoto = $staff->photo;

        // 2. Perbarui foto pegawai via POST murni (tanpa _method=PUT, aman dari WAF Hostinger)
        $postUpdateResponse = $this->actingAs($admin)->post(route('admin.resource.update', ['guru', $staff->id]), [
            'name' => "Siti 'Aisyah, S.Pd.I.",
            'position' => 'Wali Kelas 1',
            'subject' => "Al-Qur'an Hadits",
            'staff_group' => 'pendidik',
            'sort' => 1,
            'photo' => UploadedFile::fake()->image('foto-2.jpg', 800, 1000),
        ]);

        $postUpdateResponse->assertRedirect(route('admin.resource.index', 'guru'));
        $staff->refresh();
        $this->assertNotSame($oldPhoto, $staff->photo);
        Storage::disk('public')->assertMissing($oldPhoto);
        Storage::disk('public')->assertExists($staff->photo);
        $secondPhoto = $staff->photo;

        // 3. Kompatibilitas mundur: PUT tetap didukung
        $putUpdateResponse = $this->actingAs($admin)->put(route('admin.resource.update', ['guru', $staff->id]), [
            'name' => "Siti 'Aisyah, M.Pd.",
            'position' => 'Wali Kelas 1',
            'subject' => "Al-Qur'an Hadits",
            'staff_group' => 'pendidik',
            'sort' => 2,
            'photo' => UploadedFile::fake()->image('foto-3.jpg', 600, 800),
        ]);

        $putUpdateResponse->assertRedirect(route('admin.resource.index', 'guru'));
        $staff->refresh();
        $this->assertSame("Siti 'Aisyah, M.Pd.", $staff->name);
        Storage::disk('public')->assertMissing($secondPhoto);
        Storage::disk('public')->assertExists($staff->photo);
    }

    public function test_admin_can_update_settings_head_photo_via_post(): void
    {
        Storage::fake('public');

        $school = $this->createSchool();
        $admin = User::factory()->create([
            'role' => 'admin',
            'school_id' => $school->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.settings.update'), [
            'name' => $school->name,
            'primary_color' => '#0f766e',
            'head_title' => 'Kepala Sekolah',
            'head_name' => 'Ustadz Ahmad, M.Pd.',
            'head_photo' => UploadedFile::fake()->image('foto-kepsek.jpg', 800, 1000),
        ]);

        $response->assertRedirect();
        $school->refresh();
        $this->assertNotNull($school->head_photo);
        Storage::disk('public')->assertExists($school->head_photo);
    }

    public function test_operator_and_parent_receive_clear_403_messages(): void
    {
        $school = $this->createSchool();

        $operator = User::factory()->create([
            'role' => 'operator',
            'school_id' => $school->id,
            'is_active' => true,
        ]);

        $this->actingAs($operator)
            ->get(route('admin.resource.create', 'guru'))
            ->assertStatus(403)
            ->assertSee('tidak memiliki izin untuk mengelola Pegawai');

        $parent = User::factory()->create([
            'role' => 'parent',
            'school_id' => null,
            'is_active' => true,
        ]);

        $this->actingAs($parent)
            ->get(route('admin.dashboard'))
            ->assertStatus(403)
            ->assertSee('akun orang tua/wali PPDB');
    }
}
