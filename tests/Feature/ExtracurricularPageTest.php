<?php

namespace Tests\Feature;

use App\Models\Program;
use App\Models\School;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExtracurricularPageTest extends TestCase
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
            'curriculum' => 'Kurikulum Merdeka terpadu dengan pembinaan karakter Islami.',
        ]);
    }

    public function test_extracurricular_page_renders_empty_state_cleanly(): void
    {
        $school = $this->createSchool();

        $this->get(route('programs', ['school' => $school, 'page' => 'ekstrakurikuler']))
            ->assertOk()
            ->assertSee('Program Ekstrakurikuler Sedang Disiapkan')
            ->assertDontSee('exDetailModal');
    }

    public function test_extracurricular_page_renders_single_item_spotlight_without_filter_bar(): void
    {
        $school = $this->createSchool();

        $school->programs()->create([
            'kind' => 'ekstrakurikuler',
            'title' => 'Panahan (Archery)',
            'description' => "Latihan fokus, ketenangan, dan ketepatan.\n- Teknik dasar memanah\n- Etika dan keselamatan lapangan",
            'sort' => 1,
        ]);

        $this->get(route('programs', ['school' => $school, 'page' => 'ekstrakurikuler']))
            ->assertOk()
            ->assertSee('ex-grid--single', false)
            ->assertSee('Panahan (Archery)')
            ->assertSee('Teknik dasar memanah')
            ->assertDontSee('data-ex-filter="all"', false);
    }

    public function test_extracurricular_page_renders_multi_domain_showcase_and_modal_without_filter_bar(): void
    {
        $school = $this->createSchool();

        $records = [
            ['title' => 'Tahfidz Al-Qur\'an', 'description' => 'Pembinaan hafalan harian.', 'image' => 'programs/tahfidz.jpg'],
            ['title' => 'Futsal & Sepak Bola', 'description' => "Latihan kebugaran dan taktik tim.\n- Kontrol bola\n- Kerja sama tim\n- Sportivitas\n- Persiapan turnamen"],
            ['title' => 'Seni Lukis & Kaligrafi', 'description' => 'Eksplorasi ekspresi visual dan kreativitas.'],
            ['title' => 'Robotik & Coding', 'description' => 'Pengenalan logika pemrograman dan rakit robot.'],
            ['title' => 'Pramuka Penggalang', 'description' => 'Pembinaan kemandirian dan kepemimpinan lapangan.'],
        ];

        foreach ($records as $i => $item) {
            $school->programs()->create([
                'kind' => 'ekstrakurikuler',
                'title' => $item['title'],
                'description' => $item['description'],
                'image' => $item['image'] ?? null,
                'sort' => $i + 1,
            ]);
        }

        $response = $this->get(route('programs', ['school' => $school, 'page' => 'ekstrakurikuler']));

        $response->assertOk()
            ->assertSee('Co-Curricular Excellence', false)
            ->assertSee('Wadah Eksplorasi Minat, Bakat, dan Kepemimpinan')
            ->assertDontSee('ex-toolbar', false)
            ->assertDontSee('data-ex-filter=', false)
            ->assertSee('id="exSearchInput"', false)
            ->assertSee('id="exDetailModal"', false)
            ->assertSee('+1 fokus kegiatan lainnya')
            ->assertSee('Empat Pilar Pembinaan Ekstrakurikuler');
    }

    public function test_other_program_tabs_remain_untouched(): void
    {
        $school = $this->createSchool();
        $school->programs()->create([
            'kind' => 'unggulan',
            'title' => 'Bilingual Class',
            'description' => 'Pembelajaran dua bahasa aktif.',
            'sort' => 1,
        ]);

        $this->get(route('programs', ['school' => $school, 'page' => 'unggulan']))
            ->assertOk()
            ->assertSee('Bilingual Class')
            ->assertSee('class="feat"', false)
            ->assertDontSee('ex-showcase', false);

        $this->get(route('programs', ['school' => $school, 'page' => 'kurikulum']))
            ->assertOk()
            ->assertSee('Kurikulum Merdeka terpadu')
            ->assertDontSee('ex-showcase', false);
    }

    public function test_program_extracurricular_meta_classifies_domains_and_icons(): void
    {
        $cases = [
            ['Tahfidz & Tilawah', 'keislaman', 'book-open'],
            ['Panahan', 'olahraga', 'target'],
            ['Taekwondo', 'olahraga', 'shield-check'],
            ['Paduan Suara', 'seni', 'music'],
            ['Robotik', 'sains', 'cpu'],
            ['English Club', 'sains', 'globe'],
            ['Pramuka', 'kepanduan', 'tent'],
            ['Tata Boga Cilik', 'umum', 'sparkles'],
        ];

        foreach ($cases as [$title, $expectedDomain, $expectedIcon]) {
            $program = new Program([
                'kind' => 'ekstrakurikuler',
                'title' => $title,
                'description' => 'Program ekstrakurikuler berakhlak islami.',
            ]);

            $meta = $program->extracurricularMeta();

            $this->assertSame($expectedDomain, $meta['domain'], "Domain mismatch for {$title}");
            $this->assertSame($expectedIcon, $meta['icon'], "Icon mismatch for {$title}");
        }
    }
}
