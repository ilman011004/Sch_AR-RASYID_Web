<?php

namespace Tests\Feature;

use App\Models\PpdbDraft;
use App\Models\Registration;
use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PpdbFormAutoSaveTest extends TestCase
{
    use RefreshDatabase;

    private function seedSchoolAndParents(): array
    {
        School::create([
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
            'ppdb_open' => true,
            'ppdb_year' => 2026,
            'primary_color' => '#0f766e',
        ]);

        $parentA = User::factory()->create([
            'name' => 'Wali Murid A',
            'email' => 'wali.a@test.local',
            'role' => 'parent',
            'school_id' => null,
            'is_active' => true,
        ]);

        $parentB = User::factory()->create([
            'name' => 'Wali Murid B',
            'email' => 'wali.b@test.local',
            'role' => 'parent',
            'school_id' => null,
            'is_active' => true,
        ]);

        return compact('sd', 'parentA', 'parentB');
    }

    public function test_parent_draft_auto_saves_fields_and_resumes_at_last_step(): void
    {
        ['sd' => $sd, 'parentA' => $parentA, 'parentB' => $parentB] = $this->seedSchoolAndParents();

        // Simpan draf pada langkah ke-3 (indeks 2) beserta data teks, radio, dan alamat bertingkat
        $this->actingAs($parentA)
            ->postJson(route('ppdb.draft.save', $sd), [
                'current_step' => 2,
                'data' => [
                    'f_student_name' => 'Nadia Azzahra',
                    'f_gender' => 'Perempuan',
                    'f_birth_place' => 'Batulicin',
                    'f_birth_date' => '2020-05-12',
                    'f_address' => [
                        'provinsi' => 'Kalimantan Selatan',
                        'kabupaten' => 'Kabupaten Tanah Bumbu',
                        'kecamatan' => 'Batulicin',
                        'desa' => 'Segumbang',
                        'detail' => 'Jl. Mawar No. 9',
                    ],
                    'f_father_name' => 'Hendra Gunawan',
                    'f_parent_phone' => '081234567890',
                    'unknown_injected_field' => 'harus diabaikan',
                ],
            ])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'current_step' => 2,
            ]);

        $draft = PpdbDraft::where('school_id', $sd->id)->where('user_id', $parentA->id)->firstOrFail();
        $this->assertSame(2, $draft->current_step);
        $this->assertSame('Nadia Azzahra', $draft->data['f_student_name']);
        $this->assertArrayNotHasKey('unknown_injected_field', $draft->data);

        // Refresh / buka ulang halaman formulir -> nilai terisi & serverStep = 2
        $response = $this->actingAs($parentA)
            ->get(route('ppdb.form', $sd))
            ->assertOk()
            ->assertSee('Nadia Azzahra')
            ->assertSee('Hendra Gunawan')
            ->assertSee('Jl. Mawar No. 9')
            ->assertSee('serverStep: 2', false);

        $this->assertSame(2, $response->viewData('draftStep'));

        // Wali Murid B tidak melihat draf milik Wali Murid A
        $this->actingAs($parentB)
            ->get(route('ppdb.form', $sd))
            ->assertOk()
            ->assertDontSee('Nadia Azzahra')
            ->assertSee('serverStep: 0', false);
    }

    public function test_draft_files_upload_replace_delete_and_promote_on_final_submit(): void
    {
        Storage::fake('local');

        ['sd' => $sd, 'parentA' => $parentA] = $this->seedSchoolAndParents();

        // 1. Unggah berkas ke draf sementara
        $this->actingAs($parentA)
            ->postJson(route('ppdb.draft.file', $sd), [
                'field_id' => 'f_doc_birth_cert',
                'file' => UploadedFile::fake()->image('akta-lama.jpg', 400, 500),
            ])
            ->assertOk()
            ->assertJson(['ok' => true, 'field_id' => 'f_doc_birth_cert']);

        $draft = PpdbDraft::where('school_id', $sd->id)->where('user_id', $parentA->id)->firstOrFail();
        $oldAktaPath = $draft->files['f_doc_birth_cert']['path'];
        Storage::disk('local')->assertExists($oldAktaPath);

        // 2. Ganti berkas -> berkas lama otomatis terhapus
        $this->actingAs($parentA)
            ->postJson(route('ppdb.draft.file', $sd), [
                'field_id' => 'f_doc_birth_cert',
                'file' => UploadedFile::fake()->image('akta-baru.jpg', 400, 500),
            ])
            ->assertOk();

        $draft->refresh();
        $newAktaPath = $draft->files['f_doc_birth_cert']['path'];
        $this->assertNotSame($oldAktaPath, $newAktaPath);
        Storage::disk('local')->assertMissing($oldAktaPath);
        Storage::disk('local')->assertExists($newAktaPath);

        // Unggah KK dan Pas Foto ke draf
        $this->actingAs($parentA)
            ->postJson(route('ppdb.draft.file', $sd), [
                'field_id' => 'f_doc_family_card',
                'file' => UploadedFile::fake()->image('kk.jpg', 400, 500),
            ])
            ->assertOk();

        $this->actingAs($parentA)
            ->postJson(route('ppdb.draft.file', $sd), [
                'field_id' => 'f_doc_photo',
                'file' => UploadedFile::fake()->image('pas-foto.jpg', 300, 400),
            ])
            ->assertOk();

        $draft->refresh();
        $draftPaths = array_column($draft->files, 'path');
        $this->assertCount(3, $draftPaths);

        // 3. Kirim formulir final TANPA mengunggah ulang file -> draf file otomatis dipromosikan!
        $submitRes = $this->actingAs($parentA)
            ->post(route('ppdb.store', $sd), [
                'f_student_name' => 'Raka Pratama',
                'f_gender' => 'Laki-laki',
                'f_birth_place' => 'Batulicin',
                'f_birth_date' => '2019-09-10',
                'f_address' => [
                    'provinsi' => 'Kalimantan Selatan',
                    'kabupaten' => 'Kabupaten Tanah Bumbu',
                    'kecamatan' => 'Batulicin',
                    'desa' => 'Segumbang',
                    'detail' => 'Jl. Melati No. 1',
                ],
                'f_father_name' => 'Agus Salim',
                'f_mother_name' => 'Rina Kartika',
                'f_parent_phone' => '081234567899',
            ]);

        $submitRes->assertRedirect(route('ppdb.success', $sd));

        $reg = Registration::where('school_id', $sd->id)->where('user_id', $parentA->id)->firstOrFail();
        $this->assertSame('Raka Pratama', $reg->student_name);
        $this->assertNotNull($reg->doc_birth_cert);
        $this->assertNotNull($reg->doc_family_card);
        $this->assertNotNull($reg->doc_photo);
        Storage::disk('local')->assertExists($reg->doc_birth_cert);
        Storage::disk('local')->assertExists($reg->doc_family_card);
        Storage::disk('local')->assertExists($reg->doc_photo);

        // Draf & file sementara otomatis dibersihkan setelah terkirim
        $this->assertDatabaseMissing('ppdb_drafts', ['id' => $draft->id]);
        foreach ($draftPaths as $tmpPath) {
            Storage::disk('local')->assertMissing($tmpPath);
        }
    }

    public function test_reset_draft_clears_database_row_and_uploaded_temp_files(): void
    {
        Storage::fake('local');

        ['sd' => $sd, 'parentA' => $parentA] = $this->seedSchoolAndParents();

        $this->actingAs($parentA)
            ->postJson(route('ppdb.draft.save', $sd), [
                'current_step' => 3,
                'data' => ['f_student_name' => 'Calon Dihapus'],
            ])
            ->assertOk();

        $this->actingAs($parentA)
            ->postJson(route('ppdb.draft.file', $sd), [
                'field_id' => 'f_doc_photo',
                'file' => UploadedFile::fake()->image('foto.jpg', 300, 400),
            ])
            ->assertOk();

        $draft = PpdbDraft::where('school_id', $sd->id)->where('user_id', $parentA->id)->firstOrFail();
        $tmpPath = $draft->files['f_doc_photo']['path'];
        Storage::disk('local')->assertExists($tmpPath);

        // Reset draf -> baris dan berkas sementara terhapus bersih
        $this->actingAs($parentA)
            ->post(route('ppdb.draft.reset', $sd))
            ->assertRedirect(route('ppdb.form', $sd));

        $this->assertDatabaseMissing('ppdb_drafts', ['id' => $draft->id]);
        Storage::disk('local')->assertMissing($tmpPath);
    }
}
