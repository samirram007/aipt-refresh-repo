<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            $this->command?->warn('SampleDataSeeder only runs on PostgreSQL; skipped.');

            return;
        }

        $path = database_path('sql/sample_data.sql');

        if (! is_file($path)) {
            $this->command?->warn('Sample data SQL file not found: '.$path);

            return;
        }

        DB::unprepared(file_get_contents($path));

        $this->command?->info('Sample app module data seeded.');
    }
}
