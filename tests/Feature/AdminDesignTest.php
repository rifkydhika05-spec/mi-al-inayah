<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_design_pages_render_without_changing_existing_routes(): void
    {
        $admin = User::create([
            'name' => 'admin desain',
            'email' => 'design@example.test',
            'password' => Hash::make('Password123'),
            'role' => 'Administrator',
            'active' => true,
        ]);

        $this->actingAs($admin);

        foreach (['/', '/konten/profile', '/konten/ppdb', '/konten/news', '/konten/news/tambah',
            '/konten/announcements', '/konten/teachers', '/konten/achievements', '/konten/facilities',
            '/konten/extracurricular', '/konten/gallery', '/media', '/siswa', '/siswa?create=1',
            '/pengguna', '/pengguna?create=1', '/pengaturan'] as $path) {
            $this->get('/admin'.$path)->assertOk();
        }

        foreach (['announcements', 'teachers', 'achievements', 'facilities', 'extracurricular', 'gallery'] as $module) {
            $this->get('/admin/konten/'.$module.'/tambah')->assertOk();
        }

        $this->get('/admin/konten/profile')->assertSee('Informasi sekolah');
        $this->get('/admin/konten/ppdb')->assertSee('Informasi pendaftaran');
        $this->get('/admin/media')->assertSee('Belum ada foto tambahan');

        $id = DB::table('contents')->insertGetId([
            'module' => 'gallery', 'title' => 'Kegiatan kelas', 'slug' => 'kegiatan-kelas',
            'image_path' => 'images/kelas.jpg', 'status' => 'published',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->get('/admin/media')->assertSee('Kegiatan kelas')->assertSee('images/kelas.jpg');
        $this->get('/admin/konten/gallery/'.$id.'/edit')->assertOk()->assertSee('Foto tambahan');
        DB::table('contents')->insert([
            'module' => 'gallery', 'title' => 'Album belum terbit', 'slug' => 'album-belum-terbit',
            'status' => 'draft', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->get('/admin/konten/gallery?status=published')->assertOk()->assertSee('Kegiatan kelas')->assertDontSee('Album belum terbit');
    }
}
