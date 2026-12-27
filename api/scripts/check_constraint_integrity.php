<?php

/**
 * Read-only integrity check for the central connection.
 *
 * Usage: php scripts/check_constraint_integrity.php
 *
 * It checks that every foreign key points to an existing table and column,
 * and it counts orphan rows and duplicate keys on the new company tables.
 */

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$connection = 'central';
$tables = [
    'tenant_domains',
    'company_users',
    'company_modules',
    'tenant_modules',
    'tenant_users',
    'platform_companies',
    'company_database_connections',
    'fiscal_year_registry',
];

$failed = false;

echo "Foreign keys on {$connection}:\n";

foreach ($tables as $table) {
    if (! Schema::connection($connection)->hasTable($table)) {
        echo "  - {$table}: table missing\n";
        $failed = true;

        continue;
    }

    foreach (Schema::connection($connection)->getForeignKeys($table) as $foreignKey) {
        $target = $foreignKey['foreign_table'];
        $ok = Schema::connection($connection)->hasTable($target);

        foreach ($foreignKey['foreign_columns'] as $column) {
            $ok = $ok && Schema::connection($connection)->hasColumn($target, $column);
        }

        echo "  - {$table}.{$foreignKey['columns'][0]} -> {$target}: ".($ok ? 'ok' : 'BROKEN')."\n";
        $failed = $failed || ! $ok;
    }
}

$orphanChecks = [
    ['company_users', 'company_id', 'companies'],
    ['company_users', 'company_id', 'platform_companies'],
    ['company_users', 'user_id', 'users'],
    ['company_modules', 'company_id', 'companies'],
    ['company_modules', 'company_id', 'platform_companies'],
    ['tenant_domains', 'company_id', 'companies'],
];

echo "Orphan rows:\n";

foreach ($orphanChecks as [$child, $column, $parent]) {
    if (! Schema::connection($connection)->hasTable($child) || ! Schema::connection($connection)->hasTable($parent)) {
        continue;
    }

    $count = DB::connection($connection)
        ->table($child)
        ->leftJoin($parent, "{$parent}.id", '=', "{$child}.{$column}")
        ->whereNull("{$parent}.id")
        ->whereNotNull("{$child}.{$column}")
        ->count();

    echo "  - {$child}.{$column} -> {$parent}: {$count} orphan row(s)\n";
    $failed = $failed || $count > 0;
}

$duplicateChecks = [
    ['company_users', ['company_id', 'user_id']],
    ['company_modules', ['company_id', 'module']],
];

echo "Duplicate keys:\n";

foreach ($duplicateChecks as [$table, $columns]) {
    if (! Schema::connection($connection)->hasTable($table)) {
        continue;
    }

    $count = DB::connection($connection)
        ->table($table)
        ->select($columns)
        ->groupBy($columns)
        ->havingRaw('count(*) > 1')
        ->get()
        ->count();

    echo "  - {$table} (".implode(', ', $columns)."): {$count} duplicate group(s)\n";
    $failed = $failed || $count > 0;
}

echo $failed ? "\nFAILED\n" : "\nOK\n";

exit($failed ? 1 : 0);
