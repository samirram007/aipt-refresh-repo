<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Module: VoucherConfig.
 * Connection: tenant company database (master schema).
 *
 * Adds the configuration foreign keys to databases that ran migration 094
 * before the keys were defined. Fresh databases already have them, so this
 * migration skips those tables.
 */
return new class extends Migration
{
    protected $connection = 'company';

    /**
     * @return array<int, array{table: string, column: string, target: string, onDelete: string}>
     */
    private function relations(): array
    {
        return [
            ['table' => 'voucher_classes', 'column' => 'voucher_type_id', 'target' => 'voucher_types', 'onDelete' => 'cascade'],
            ['table' => 'voucher_class_versions', 'column' => 'voucher_class_id', 'target' => 'voucher_classes', 'onDelete' => 'cascade'],
            ['table' => 'voucher_numbering_policies', 'column' => 'voucher_class_id', 'target' => 'voucher_classes', 'onDelete' => 'cascade'],
            ['table' => 'voucher_numbering_series', 'column' => 'voucher_class_id', 'target' => 'voucher_classes', 'onDelete' => 'cascade'],
            ['table' => 'voucher_number_sequences', 'column' => 'series_id', 'target' => 'voucher_numbering_series', 'onDelete' => 'cascade'],
            ['table' => 'voucher_number_allocations', 'column' => 'series_id', 'target' => 'voucher_numbering_series', 'onDelete' => 'cascade'],
            ['table' => 'voucher_number_allocations', 'column' => 'sequence_id', 'target' => 'voucher_number_sequences', 'onDelete' => 'cascade'],
            ['table' => 'voucher_configuration_audit_logs', 'column' => 'voucher_class_id', 'target' => 'voucher_classes', 'onDelete' => 'set null'],
            ['table' => 'voucher_configuration_audit_logs', 'column' => 'version_id', 'target' => 'voucher_class_versions', 'onDelete' => 'set null'],
            ['table' => 'voucher_type_overrides', 'column' => 'voucher_type_id', 'target' => 'voucher_types', 'onDelete' => 'cascade'],
        ];
    }

    public function up(): void
    {
        foreach ($this->relations() as $relation) {
            $table = $relation['table'];
            $column = $relation['column'];
            $target = $relation['target'];

            if (! Schema::hasTable($table) || ! Schema::hasTable($target)) {
                continue;
            }

            $exists = collect(Schema::getForeignKeys($table))
                ->contains(fn (array $foreignKey) => in_array($column, $foreignKey['columns'], true)
                    && $foreignKey['foreign_table'] === $target);

            if ($exists) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($column, $target, $relation) {
                $foreign = $blueprint->foreign($column)->references('id')->on($target);

                match ($relation['onDelete']) {
                    'cascade' => $foreign->cascadeOnDelete(),
                    'set null' => $foreign->nullOnDelete(),
                    default => $foreign,
                };
            });
        }
    }

    public function down(): void
    {
        foreach ($this->relations() as $relation) {
            $table = $relation['table'];
            $column = $relation['column'];

            if (! Schema::hasTable($table)) {
                continue;
            }

            $exists = collect(Schema::getForeignKeys($table))
                ->contains(fn (array $foreignKey) => in_array($column, $foreignKey['columns'], true));

            if ($exists) {
                Schema::table($table, function (Blueprint $blueprint) use ($column) {
                    $blueprint->dropForeign([$column]);
                });
            }
        }
    }
};
