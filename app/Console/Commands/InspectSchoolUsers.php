<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class InspectSchoolUsers extends Command
{
    protected $signature = 'school:inspect-users';
    protected $description = 'Periksa koneksi SQLite dan akun pengelola tanpa membaca password';

    public function handle(): int
    {
        $connection = config('database.default');
        $database = config("database.connections.{$connection}.database");
        $this->line('Koneksi Laravel: '.$connection);
        $this->line('Database Laravel: '.$database);

        if ($connection !== 'sqlite' || !is_file($database)) {
            $this->error('Perintah ini memerlukan file SQLite yang aktif dan tersedia.');
            return self::FAILURE;
        }

        $this->line('File tersedia: ya ('.number_format(filesize($database), 0, ',', '.').' byte)');
        if (!Schema::hasTable('users')) {
            $this->error('Tabel users belum tersedia.');
            return self::FAILURE;
        }

        $columns = DB::select('PRAGMA table_info(users)');
        $this->newLine();
        $this->info('Struktur kolom users:');
        $this->table(['Kolom', 'Tipe', 'Wajib', 'Primary key'], array_map(function ($column) {
            return [$column->name, $column->type, $column->notnull ? 'Ya' : 'Tidak', $column->pk ? 'Ya' : 'Tidak'];
        }, $columns));

        $users = DB::table('users')->select('name', 'role', 'active', 'failed_attempts', 'locked_until')->orderBy('name')->get();
        $this->newLine();
        $this->info('Akun tersedia (tanpa password hash):');
        $this->table(['Username', 'Role', 'Aktif', 'Gagal login', 'Terkunci hingga'], $users->map(function ($user) {
            return [$user->name, $user->role, $user->active ? 'Ya' : 'Tidak', $user->failed_attempts,
                $user->locked_until ?: 'Tidak'];
        })->all());

        $activeAdmins = $users->filter(function ($user) { return $user->role === 'Administrator' && $user->active; });
        $this->newLine();
        $this->line('Administrator aktif: '.$activeAdmins->count());
        return self::SUCCESS;
    }
}
