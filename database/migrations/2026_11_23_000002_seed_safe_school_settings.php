<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        foreach (['school_name' => 'MI Al-Inayah Jakarta Timur', 'ppdb_status' => 'Belum dibuka',
            'student_directory_public_enabled' => '0', 'student_consent_documented' => '0'] as $key => $value) {
            DB::table('school_settings')->insert(['key' => $key, 'value' => $value]);
        }
    }

    public function down(): void
    {
        DB::table('school_settings')->whereIn('key', ['school_name', 'ppdb_status',
            'student_directory_public_enabled', 'student_consent_documented'])->delete();
    }
};
