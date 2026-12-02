<?php

namespace Tests\Unit;

use App\Support\School;
use PHPUnit\Framework\TestCase;

class WhatsAppLinkTest extends TestCase
{
    public function test_indonesian_phone_formats_produce_the_same_encoded_chat_link(): void
    {
        $message = 'Assalamualaikum, biaya & jadwal PPDB?';
        $expected = 'https://wa.me/6285219892673?text='.rawurlencode($message);

        foreach (['085219892673', '0852 1989 2673', '6285219892673', '+62 (852) 1989-2673', '006285219892673', '85219892673'] as $number) {
            $this->assertSame($expected, School::whatsappUrl($number, $message));
        }
    }

    public function test_invalid_numbers_do_not_produce_a_broken_or_unintended_link(): void
    {
        foreach (['', '1234', 'not-a-number', 'javascript:085219892673', '+1 555 123 4567', '085219892673999999'] as $number) {
            $this->assertNull(School::whatsappUrl($number, 'Informasi PPDB'));
        }
    }
}
