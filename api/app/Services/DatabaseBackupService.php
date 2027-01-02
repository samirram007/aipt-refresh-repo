<?php

namespace App\Services;

use App\Modules\CentralModule\v1\Company\Models\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Stores and restores logical JSON snapshots of a company database.
 * Snapshots include the public schema and every fiscal-year schema.
 */
class DatabaseBackupService
{
    public function __construct(private TenantProvisioner $provisioner) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function list(Company $company): array
    {
        $directory = $this->directory($company);

        if (! File::isDirectory($directory)) {
            return [];
        }

        $backups = [];

        foreach (File::glob($directory.'/*.meta.json') as $file) {
            $decoded = json_decode((string) File::get($file), true);

            if (is_array($decoded)) {
                $backups[] = $this->publicMeta($decoded);
            }
        }

        usort($backups, fn (array $a, array $b) => strcmp((string) $b['createdAt'], (string) $a['createdAt']));

        return $backups;
    }

    /**
     * @return array<string, mixed>
     */
    public function create(Company $company): array
    {
        if (! $company->database_name) {
            abort(422, 'This company does not have a database.');
        }

        $id = $company->id.'-'.now()->format('Ymd-His').'-'.Str::lower(Str::random(6));
        $createdAt = now()->toISOString();

        $snapshot = $this->provisioner->withCompanyDatabase($company, function () use ($company, $id, $createdAt) {
            $driver = DB::connection('company')->getDriverName();
            $schemas = $this->schemas($driver);
            $tables = [];

            foreach ($schemas as $schema) {
                foreach ($this->tablesForSchema($driver, $schema) as $table) {
                    $query = DB::connection('company')->table($this->qualified($driver, $schema, $table));
                    $rows = array_map(
                        fn ($row) => (array) $row,
                        $query->get()->all(),
                    );

                    $tables[] = [
                        'schema' => $schema,
                        'name' => $table,
                        'rows' => $rows,
                    ];
                }
            }

            return [
                'version' => 1,
                'id' => $id,
                'companyId' => (string) $company->id,
                'companyName' => (string) $company->name,
                'database' => (string) $company->database_name,
                'driver' => $driver,
                'createdAt' => $createdAt,
                'schemas' => $schemas,
                'tables' => $tables,
            ];
        });

        $directory = $this->directory($company);
        File::ensureDirectoryExists($directory);

        $json = json_encode($snapshot, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
        if ($json === false) {
            throw new RuntimeException('Could not encode the database backup.');
        }

        File::put($this->backupPath($company, $id), $json);

        $meta = [
            'id' => $id,
            'companyId' => (string) $company->id,
            'companyName' => (string) $company->name,
            'database' => (string) $company->database_name,
            'createdAt' => $createdAt,
            'size' => strlen($json),
            'schemas' => $snapshot['schemas'],
            'tableCount' => count($snapshot['tables']),
            'rowCount' => array_sum(array_map(fn (array $table) => count($table['rows']), $snapshot['tables'])),
        ];

        File::put($this->metaPath($company, $id), json_encode($meta, JSON_UNESCAPED_SLASHES));
        $snapshot = $meta;

        return $this->publicMeta($snapshot);
    }

    /**
     * @return array<string, mixed>
     */
    public function restore(Company $company, string $backupId): array
    {
        if (! $company->database_name) {
            abort(422, 'This company does not have a database.');
        }

        $this->assertBackupId($backupId);
        $backupPath = $this->backupPath($company, $backupId);

        if (! File::exists($backupPath)) {
            abort(404, 'Backup not found.');
        }

        $snapshot = json_decode((string) File::get($backupPath), true);

        if (! is_array($snapshot) || (string) ($snapshot['companyId'] ?? '') !== (string) $company->id) {
            abort(422, 'The backup file is not valid for this company.');
        }

        $this->provisioner->withCompanyDatabase($company, function () use ($snapshot) {
            $driver = DB::connection('company')->getDriverName();
            $tables = (array) ($snapshot['tables'] ?? []);

            if ($driver === 'pgsql') {
                $this->restorePostgres($tables);
            } else {
                $this->restoreSqlite($tables);
            }
        });

        return [
            'id' => $backupId,
            'companyId' => (string) $company->id,
            'restoredAt' => now()->toISOString(),
            'tableCount' => count((array) ($snapshot['tables'] ?? [])),
        ];
    }

    public function pathForDownload(Company $company, string $backupId): string
    {
        $this->assertBackupId($backupId);
        $path = $this->backupPath($company, $backupId);

        if (! File::exists($path)) {
            abort(404, 'Backup not found.');
        }

        return $path;
    }

    /**
     * @param  array<int, array<string, mixed>>  $tables
     */
    private function restorePostgres(array $tables): void
    {
        $replicationOff = false;

        try {
            DB::connection('company')->statement('SET session_replication_role = replica');
            $replicationOff = true;
        } catch (\Throwable) {
            // The database user may not be a superuser; continue with normal FK checks.
        }

        try {
            DB::connection('company')->transaction(function () use ($tables) {
                foreach ($tables as $table) {
                    DB::connection('company')->statement(
                        'TRUNCATE TABLE '.$this->quoted('pgsql', (string) $table['schema'], (string) $table['name']).' RESTART IDENTITY CASCADE'
                    );
                }

                foreach ($tables as $table) {
                    $qualified = $this->qualified('pgsql', (string) $table['schema'], (string) $table['name']);
                    $this->insertRows($qualified, (array) ($table['rows'] ?? []));
                }
            });
        } finally {
            if ($replicationOff) {
                try {
                    DB::connection('company')->statement('SET session_replication_role = origin');
                } catch (\Throwable) {
                }
            }
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $tables
     */
    private function restoreSqlite(array $tables): void
    {
        DB::connection('company')->statement('PRAGMA foreign_keys = OFF');

        try {
            DB::connection('company')->transaction(function () use ($tables) {
                foreach ($tables as $table) {
                    DB::connection('company')->table((string) $table['name'])->delete();
                }

                foreach ($tables as $table) {
                    $this->insertRows((string) $table['name'], (array) ($table['rows'] ?? []));
                }
            });
        } finally {
            DB::connection('company')->statement('PRAGMA foreign_keys = ON');
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     */
    private function insertRows(string $table, array $rows): void
    {
        if ($rows === []) {
            return;
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            DB::connection('company')->table($table)->insert($chunk);
        }
    }

    /**
     * @return array<int, string>
     */
    private function schemas(string $driver): array
    {
        if ($driver !== 'pgsql') {
            return ['public'];
        }

        $rows = DB::connection('company')->select(
            "select nspname from pg_namespace where nspname = 'public' or nspname like 'fy_%' order by nspname"
        );

        return array_values(array_filter(array_map(fn ($row) => (string) $row->nspname, $rows)));
    }

    /**
     * @return array<int, string>
     */
    private function tablesForSchema(string $driver, string $schema): array
    {
        if ($driver === 'pgsql') {
            $rows = DB::connection('company')->select(
                "select table_name from information_schema.tables where table_schema = ? and table_type = 'BASE TABLE' order by table_name",
                [$schema],
            );

            return array_map(fn ($row) => (string) $row->table_name, $rows);
        }

        $rows = DB::connection('company')->select(
            "select name from sqlite_master where type = 'table' and name not like 'sqlite_%' order by name"
        );

        return array_map(fn ($row) => (string) $row->name, $rows);
    }

    private function qualified(string $driver, string $schema, string $table): string
    {
        return $driver === 'pgsql' ? $schema.'.'.$table : $table;
    }

    private function quoted(string $driver, string $schema, string $table): string
    {
        if ($driver !== 'pgsql') {
            return '"'.str_replace('"', '""', $table).'"';
        }

        return '"'.str_replace('"', '""', $schema).'"."'.str_replace('"', '""', $table).'"';
    }

    private function directory(Company $company): string
    {
        return storage_path('app/database-backups/'.$company->id);
    }

    private function backupPath(Company $company, string $backupId): string
    {
        return $this->directory($company).'/'.$backupId.'.json';
    }

    private function metaPath(Company $company, string $backupId): string
    {
        return $this->directory($company).'/'.$backupId.'.meta.json';
    }

    private function assertBackupId(string $backupId): void
    {
        if ($backupId === '' || basename($backupId) !== $backupId || ! preg_match('/^[A-Za-z0-9._-]+$/', $backupId)) {
            abort(422, 'Invalid backup id.');
        }
    }

    /**
     * @param  array<string, mixed>  $meta
     * @return array<string, mixed>
     */
    private function publicMeta(array $meta): array
    {
        return [
            'id' => (string) ($meta['id'] ?? ''),
            'companyId' => (string) ($meta['companyId'] ?? ''),
            'companyName' => (string) ($meta['companyName'] ?? ''),
            'database' => (string) ($meta['database'] ?? ''),
            'createdAt' => (string) ($meta['createdAt'] ?? ''),
            'size' => (int) ($meta['size'] ?? 0),
            'schemas' => (array) ($meta['schemas'] ?? []),
            'tableCount' => (int) ($meta['tableCount'] ?? 0),
            'rowCount' => (int) ($meta['rowCount'] ?? 0),
        ];
    }
}
