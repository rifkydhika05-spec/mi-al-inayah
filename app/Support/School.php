<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class School
{
    public const MODULES = [
        'profile' => 'Profil Sekolah', 'vision' => 'Visi & Misi', 'program' => 'Program',
        'teachers' => 'Guru & Tenaga Pendidik', 'achievements' => 'Prestasi',
        'facilities' => 'Fasilitas', 'extracurricular' => 'Ekstrakurikuler',
        'organization' => 'Struktur Organisasi', 'news' => 'Berita',
        'announcements' => 'Pengumuman', 'agenda' => 'Agenda',
        'gallery' => 'Galeri', 'videos' => 'Video', 'banners' => 'Banner',
        'ppdb' => 'Informasi PPDB', 'uniforms' => 'Panduan Seragam',
    ];

    public static function setting(string $key, string $fallback = ''): string
    {
        return (string) (DB::table('school_settings')->where('key', $key)->value('value') ?? $fallback);
    }

    public static function whatsappUrl(string $number, string $message): ?string
    {
        $number = trim($number);
        if ($number === '' || preg_match('/[^0-9+\s().-]/', $number)) {
            return null;
        }

        $digits = preg_replace('/\D/', '', $number);
        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        if (!preg_match('/^628[0-9]{7,12}$/', $digits)) {
            return null;
        }

        return 'https://wa.me/'.$digits.'?text='.rawurlencode($message);
    }

    public static function published(string $module)
    {
        return DB::table('contents')->where('module', $module)->where('status', 'published')
            ->where(function ($q) { $q->whereNull('publish_at')->orWhere('publish_at', '<=', now()); });
    }

    public static function log(string $action, string $description): void
    {
        DB::table('activity_logs')->insert(['user_id' => auth()->id(), 'action' => $action,
            'description' => $description, 'created_at' => now(), 'updated_at' => now()]);
    }
}
