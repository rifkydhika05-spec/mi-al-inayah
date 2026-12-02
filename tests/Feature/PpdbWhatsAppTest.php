<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PpdbWhatsAppTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_links_use_the_banner_contact_until_admin_configures_another_number(): void
    {
        $this->get('/ppdb')->assertOk()
            ->assertSee('https://wa.me/6285219892673?text=', false)
            ->assertSee(rawurlencode('Assalamualaikum, saya ingin bertanya mengenai pendaftaran siswa baru MI Al-Inayah. Mohon informasi persyaratan, biaya, dan alur pendaftaran. Terima kasih.'), false);

        DB::table('school_settings')->updateOrInsert(['key' => 'school_whatsapp'], ['value' => '+62 853-5588-7593']);
        $this->get('/ppdb')->assertOk()
            ->assertSee('https://wa.me/6285355887593?text=', false)
            ->assertDontSee('https://wa.me/6285219892673', false);

        DB::table('school_settings')->where('key', 'school_whatsapp')->update(['value' => 'invalid']);
        $this->get('/ppdb')->assertOk()->assertDontSee('https://wa.me/', false)->assertSee('Hubungi sekolah');
    }
}
