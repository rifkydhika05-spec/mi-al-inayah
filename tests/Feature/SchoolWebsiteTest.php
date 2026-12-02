<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SchoolWebsiteTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'Administrator'): User
    {
        return User::create(['name' => 'pengelola'.($role === 'Editor' ? 'editor' : 'admin'),
            'email' => strtolower($role).'@example.test', 'password' => Hash::make('Password123'),
            'role' => $role, 'active' => true]);
    }

    public function test_public_routes_render_and_unknown_route_is_404(): void
    {
        foreach (['/', '/profil', '/profil/visi-misi', '/program', '/informasi', '/galeri', '/ppdb', '/kontak', '/guru',
            '/prestasi', '/fasilitas', '/siswa', '/jadwal', '/ekstrakurikuler', '/struktur-organisasi', '/agenda'] as $path) {
            $this->get($path)->assertOk();
        }
        $this->get('/tidak-ada')->assertNotFound();
    }

    public function test_draft_is_private_and_published_is_visible(): void
    {
        $this->actingAs($this->user());
        $this->post('/admin/konten/news', ['title' => 'Kabar Sekolah', 'body' => 'Informasi baru', 'status' => 'draft'])->assertRedirect();
        $item = DB::table('contents')->first();
        $this->get('/berita/'.$item->slug)->assertNotFound();
        $this->put('/admin/konten/news/'.$item->id, ['title' => 'Kabar Sekolah', 'body' => '<script>alert(1)</script>', 'status' => 'published'])->assertRedirect();
        $this->get('/berita/'.$item->slug)->assertOk()->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_editor_cannot_change_settings_or_users(): void
    {
        $this->actingAs($this->user('Editor'));
        $this->get('/admin/pengaturan')->assertForbidden();
        $this->get('/admin/pengguna')->assertForbidden();
        $this->put('/admin/pengaturan', ['school_name' => 'Changed', 'ppdb_status' => 'Dibuka'])->assertForbidden();
    }

    public function test_schedule_conflict_is_rejected(): void
    {
        $this->actingAs($this->user());
        $this->post('/admin/kelas', ['name' => '1A', 'grade' => 1])->assertRedirect();
        $class = DB::table('school_classes')->first();
        $data = ['school_class_id' => $class->id, 'day' => 1, 'starts_at' => '07:00', 'ends_at' => '08:00', 'subject' => 'Bahasa Indonesia'];
        $this->post('/admin/jadwal', $data)->assertRedirect();
        $this->post('/admin/jadwal', array_merge($data, ['starts_at' => '07:30', 'ends_at' => '08:30']))->assertSessionHasErrors('starts_at');
        $this->assertSame(1, DB::table('schedules')->count());
    }

    public function test_student_identity_is_hidden_by_default(): void
    {
        $this->actingAs($this->user());
        $this->post('/admin/kelas', ['name' => '1A', 'grade' => 1]);
        $class = DB::table('school_classes')->first();
        $this->post('/admin/siswa', ['name' => 'Nama Rahasia', 'gender' => 'P', 'school_class_id' => $class->id, 'active' => 1]);
        $this->get('/siswa')->assertOk()->assertDontSee('Nama Rahasia');
        $this->put('/admin/pengaturan', ['school_name' => 'MI Al-Inayah Jakarta Timur', 'ppdb_status' => 'Belum dibuka',
            'student_directory_public_enabled' => 1, 'student_consent_documented' => 1])->assertSessionHasErrors('student_consent_documented');
        $this->get('/siswa')->assertDontSee('Nama Rahasia');
    }

    public function test_login_locks_after_five_failures(): void
    {
        $user = $this->user();
        for ($i = 0; $i < 5; $i++) $this->post('/admin/login', ['identity' => $user->email, 'password' => 'incorrect']);
        $this->assertNotNull($user->fresh()->locked_until);
        $this->post('/admin/login', ['identity' => $user->email, 'password' => 'Password123'])->assertSessionHasErrors('identity');
    }

    public function test_contact_message_is_saved_after_validation(): void
    {
        $this->post('/kontak', ['name' => 'Pengunjung', 'contact' => 'pengunjung@example.test', 'subject' => 'Pertanyaan', 'message' => 'Saya ingin bertanya tentang madrasah.'])->assertRedirect();
        $this->assertDatabaseHas('contact_messages', ['status' => 'unread', 'subject' => 'Pertanyaan']);
        $this->post('/kontak', ['name' => 'Bot', 'website' => 'https://spam.test'])->assertSessionHasErrors();
    }

    public function test_admin_pages_render_for_administrator(): void
    {
        $this->actingAs($this->user());
        foreach (['/admin', '/admin/konten/news', '/admin/konten/news/tambah', '/admin/kelas',
            '/admin/siswa', '/admin/jadwal', '/admin/pesan', '/admin/pengaturan', '/admin/pengguna'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_ppdb_setting_is_reflected_on_home_and_ppdb(): void
    {
        $this->actingAs($this->user());
        $this->put('/admin/pengaturan', ['school_name' => 'MI Al-Inayah Jakarta Timur',
            'ppdb_status' => 'Dibuka', 'ppdb_year' => '2027/2028'])->assertRedirect();
        $this->get('/')->assertSee('Status: Dibuka');
        $this->get('/ppdb')->assertSee('Status: Dibuka')->assertSee('2027/2028');
    }

    public function test_image_upload_accepts_png_and_rejects_executable(): void
    {
        Storage::fake('public');
        $this->actingAs($this->user());
        $path = tempnam(sys_get_temp_dir(), 'school_png_');
        file_put_contents($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/3XcAAAAASUVORK5CYII='));
        try {
            $this->post('/admin/konten/facilities', ['title' => 'Ruang Belajar', 'status' => 'published',
                'image' => new UploadedFile($path, 'ruang.png', 'image/png', null, true)])->assertRedirect();
            $item = DB::table('contents')->first();
            $this->assertNotNull($item->image_path);
            Storage::disk('public')->assertExists($item->image_path);
            $this->post('/admin/konten/facilities/'.$item->id.'/media', ['images' => [
                new UploadedFile($path, 'tambahan.png', 'image/png', null, true)]])->assertRedirect();
            $this->assertSame(1, DB::table('content_media')->count());
            $this->get('/fasilitas/'.$item->slug)->assertOk()->assertSee('Dokumentasi foto');
            $this->post('/admin/konten/facilities', ['title' => 'File salah', 'status' => 'published',
                'image' => UploadedFile::fake()->create('script.php', 1, 'application/x-php')])->assertSessionHasErrors('image');
        } finally { unlink($path); }
    }

    public function test_organization_parent_cycle_is_rejected(): void
    {
        $this->actingAs($this->user());
        $this->post('/admin/konten/organization', ['title' => 'Kepala', 'status' => 'published'])->assertRedirect();
        $head = DB::table('contents')->where('title', 'Kepala')->first();
        $this->post('/admin/konten/organization', ['title' => 'Koordinator', 'status' => 'published', 'parent_id' => $head->id])->assertRedirect();
        $child = DB::table('contents')->where('title', 'Koordinator')->first();
        $this->get('/struktur-organisasi')->assertOk()->assertSee('Koordinator');
        $this->put('/admin/konten/organization/'.$head->id, ['title' => 'Kepala', 'status' => 'published', 'parent_id' => $child->id])->assertSessionHasErrors('parent_id');
    }

    public function test_admin_can_upload_logo_and_home_banner_later(): void
    {
        Storage::fake('public');
        $this->actingAs($this->user());
        $path = tempnam(sys_get_temp_dir(), 'school_brand_');
        file_put_contents($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/3XcAAAAASUVORK5CYII='));
        try {
            $this->put('/admin/pengaturan', ['school_name' => 'MI Al-Inayah Jakarta Timur', 'ppdb_status' => 'Belum dibuka',
                'school_logo_file' => new UploadedFile($path, 'logo.png', 'image/png', null, true)])->assertRedirect();
            $logo = DB::table('school_settings')->where('key', 'school_logo')->value('value');
            Storage::disk('public')->assertExists($logo);
            $this->post('/admin/konten/banners', ['title' => 'Selamat Datang', 'status' => 'published',
                'image' => new UploadedFile($path, 'banner.png', 'image/png', null, true)])->assertRedirect();
            $this->get('/')->assertOk()->assertSee('has-photo');
        } finally { unlink($path); }
    }
}
