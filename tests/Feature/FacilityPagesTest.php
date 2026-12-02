<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\FacilitySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FacilityPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_school_facilities_and_photo_details_are_visible(): void
    {
        $this->get('/fasilitas')->assertOk()
            ->assertSee('Ruang Kelas')
            ->assertSee('Perpustakaan')
            ->assertSee('Lapangan Sekolah')
            ->assertSee('assets/school/facilities/ruang-kelas.png');

        $this->get('/fasilitas/ruang-kelas')->assertOk()
            ->assertSee('Ruang Kelas')
            ->assertSee('assets/school/facilities/ruang-kelas-detail.png')
            ->assertSee('Lihat lebih dekat');
    }

    public function test_published_admin_facility_uses_same_design_and_shows_extra_photos(): void
    {
        $id = DB::table('contents')->insertGetId([
            'module' => 'facilities', 'title' => 'Taman Belajar', 'slug' => 'taman-belajar',
            'summary' => 'Tempat belajar di luar kelas.', 'body' => 'Siswa dapat belajar bersama.',
            'status' => 'published', 'image_path' => 'images/taman.png',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('content_media')->insert([
            'content_id' => $id, 'path' => 'images/taman-detail.png',
            'alt_text' => 'Foto taman belajar', 'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->get('/fasilitas')->assertOk()->assertSee('Taman Belajar');
        $this->get('/fasilitas/taman-belajar')->assertOk()
            ->assertSee('Tempat belajar di luar kelas.')
            ->assertSee('images/taman-detail.png')
            ->assertSee('Foto taman belajar');
    }

    public function test_draft_facility_is_not_public_and_missing_details_are_404(): void
    {
        DB::table('contents')->insert([
            'module' => 'facilities', 'title' => 'Ruang Kelas Draf', 'slug' => 'ruang-kelas',
            'status' => 'draft', 'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->get('/fasilitas')->assertOk()->assertDontSee('Ruang Kelas Draf');
        $this->get('/fasilitas/ruang-kelas')->assertNotFound();
        $this->get('/fasilitas/tidak-ada')->assertNotFound();
    }

    public function test_seeded_facilities_are_editable_records_with_photo_details(): void
    {
        Storage::fake('public');
        $this->seed(FacilitySeeder::class);
        $this->seed(FacilitySeeder::class);

        $this->assertSame(5, DB::table('contents')->where('module', 'facilities')->count());
        $this->assertSame(5, DB::table('content_media')->count());
        Storage::disk('public')->assertExists('images/facilities/ruang-kelas.png');
        $this->get('/fasilitas')->assertOk()->assertSee('Ruang Kelas');
        $this->get('/fasilitas/ruang-kelas')->assertOk()->assertSee('images/facilities/ruang-kelas-detail.png');

        $admin = User::create([
            'name' => 'Admin Fasilitas', 'email' => 'admin-fasilitas@example.test',
            'password' => Hash::make('Password123'), 'role' => 'Administrator', 'active' => true,
        ]);
        $id = DB::table('contents')->where('slug', 'ruang-kelas')->value('id');
        $this->actingAs($admin)->get('/admin/konten/facilities')->assertOk()->assertSee('Ruang Kelas');
        $this->get('/admin/konten/facilities/'.$id.'/edit')->assertOk()->assertSee('Lihat detail fasilitas');
    }
}
