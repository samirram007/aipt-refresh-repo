<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Checks the migration tree order and naming.
 *
 * Each connection has its own folder:
 * - database/migrations: central database (timestamps)
 * - database/module_migrations/master: tenant company database
 * - database/module_migrations/fiscal: tenant fiscal-year schema
 *
 * Module migrations use "<serial>_<Module>_<...>". A module can own several
 * tables and then uses a sub-serial, for example 073_User_01_..., 073_User_02_...
 */
class MigrationOrderTest extends TestCase
{
    /**
     * @return array<string, string>
     */
    private function folders(): array
    {
        return [
            'central' => base_path('database/migrations'),
            'tenant master' => base_path('database/module_migrations/master'),
            'tenant fiscal' => base_path('database/module_migrations/fiscal'),
        ];
    }

    public function test_central_migrations_sort_in_timestamp_order(): void
    {
        $files = $this->files('central');

        $sorted = $files;
        sort($sorted);

        $this->assertSame($sorted, $files);
        $this->assertSame(count($files), count(array_unique($files)));

        foreach ($files as $file) {
            $this->assertMatchesRegularExpression(
                '/^\d{4}_\d{2}_\d{2}_\d{6}_[a-z0-9_]+\.php$/',
                $file,
                "Central migration {$file} must use a timestamp name.",
            );
        }
    }

    public function test_module_migrations_sort_in_serial_order(): void
    {
        foreach (['tenant master', 'tenant fiscal'] as $connection) {
            $files = $this->files($connection);
            $serials = array_map([$this, 'serial'], $files);

            $sortedSerials = $serials;
            sort($sortedSerials);

            $this->assertSame($sortedSerials, $serials, "{$connection} migrations are not in serial order.");
        }
    }

    public function test_module_migrations_follow_the_module_naming_scheme(): void
    {
        foreach (['tenant master', 'tenant fiscal'] as $connection) {
            foreach ($this->files($connection) as $file) {
                $ok = preg_match('/^\d{3}_[A-Z][A-Za-z0-9]*_\d{4}_\d{2}_\d{2}_\d{6}_[a-z0-9_]+\.php$/', $file) === 1
                    || preg_match('/^\d{3}_[A-Z][A-Za-z0-9]*_\d{2}_[a-z0-9_]+\.php$/', $file) === 1;

                $this->assertTrue(
                    $ok,
                    "{$connection} migration {$file} must start with a serial, a module name and a timestamp or sub-serial.",
                );
            }
        }
    }

    public function test_no_two_migrations_share_the_same_serial_and_module(): void
    {
        foreach (['tenant master', 'tenant fiscal'] as $connection) {
            $seen = [];

            foreach ($this->files($connection) as $file) {
                $key = $this->serialAndModule($file);

                $this->assertFalse(
                    isset($seen[$key]),
                    "{$connection} has a serial collision for {$key}: ".($seen[$key] ?? '')." and {$file}.",
                );

                $seen[$key] = $file;
            }
        }
    }

    public function test_master_and_fiscal_migration_names_do_not_collide(): void
    {
        $master = $this->files('tenant master');
        $fiscal = $this->files('tenant fiscal');

        $this->assertSame([], array_values(array_intersect($master, $fiscal)));
    }

    /**
     * @return array<int, string>
     */
    private function files(string $connection): array
    {
        $path = $this->folders()[$connection];

        $files = array_values(array_filter(
            scandir($path) ?: [],
            fn (string $file) => str_ends_with($file, '.php'),
        ));

        sort($files);

        return $files;
    }

    private function serial(string $file): int
    {
        return (int) strtok($file, '_');
    }

    private function serialAndModule(string $file): string
    {
        $parts = explode('_', $file);
        $key = $parts[0].'_'.$parts[1];

        if (isset($parts[2]) && preg_match('/^\d{2}$/', $parts[2]) === 1) {
            $key .= '_'.$parts[2];
        }

        return $key;
    }
}
