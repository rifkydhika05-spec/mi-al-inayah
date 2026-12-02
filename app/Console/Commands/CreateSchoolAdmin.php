<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateSchoolAdmin extends Command
{
    protected $signature = 'school:create-admin';
    protected $description = 'Buat akun administrator sekolah secara interaktif';

    public function handle(): int
    {
        if (User::where('role', 'Administrator')->where('active', true)->exists()) {
            $this->error('Administrator aktif sudah ada. Gunakan panel admin untuk mengelola akun.');
            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Username administrator'));
        $email = trim((string) $this->ask('Email resmi administrator'));
        $password = (string) $this->secret('Kata sandi kuat (minimal 12 karakter, huruf dan angka)');
        $confirmation = (string) $this->secret('Ulangi kata sandi');
        if (strlen($name) < 4 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $this->error('Data akun tidak valid.'); return self::FAILURE;
        }
        if (!hash_equals($password, $confirmation)) {
            $this->error('Konfirmasi kata sandi tidak cocok.'); return self::FAILURE;
        }
        if (User::where('name', $name)->orWhere('email', $email)->exists()) {
            $this->error('Username atau email sudah digunakan.'); return self::FAILURE;
        }
        User::create(['name' => $name, 'email' => $email, 'password' => Hash::make($password),
            'role' => 'Administrator', 'active' => true]);
        $this->info('Administrator berhasil dibuat.'); return self::SUCCESS;
    }
}
