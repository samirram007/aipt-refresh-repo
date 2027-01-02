<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'central';

    public function up(): void
    {
        $schema = Schema::connection('central');

        if (! $schema->hasTable('companies')) {
            return;
        }

        if (! $schema->hasColumn('companies', 'timezone')) {
            $schema->table('companies', function (Blueprint $table) {
                $table->string('timezone', 64)->default('Asia/Kolkata');
            });
        }

        $valid = array_flip(timezone_identifiers_list());

        DB::connection('central')
            ->table('companies')
            ->select(['id', 'timezone', 'settings'])
            ->orderBy('id')
            ->chunk(100, function ($rows) use ($valid) {
                foreach ($rows as $row) {
                    $settings = is_string($row->settings)
                        ? json_decode($row->settings, true)
                        : (array) $row->settings;

                    if (! is_array($settings)) {
                        $settings = [];
                    }

                    $candidate = trim((string) (
                        $settings['database_timezone']
                        ?? $settings['timezone']
                        ?? $row->timezone
                        ?? ''
                    ));

                    if ($candidate === '' || ! isset($valid[$candidate])) {
                        $candidate = 'Asia/Kolkata';
                    }

                    $settings['timezone'] = $candidate;

                    DB::connection('central')
                        ->table('companies')
                        ->where('id', $row->id)
                        ->update([
                            'timezone' => $candidate,
                            'settings' => json_encode($settings),
                        ]);
                }
            });
    }

    public function down(): void
    {
        $schema = Schema::connection('central');

        if ($schema->hasTable('companies') && $schema->hasColumn('companies', 'timezone')) {
            $schema->table('companies', function (Blueprint $table) {
                $table->dropColumn('timezone');
            });
        }
    }
};
