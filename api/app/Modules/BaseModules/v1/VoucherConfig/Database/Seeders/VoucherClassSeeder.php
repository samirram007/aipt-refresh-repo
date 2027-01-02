<?php

namespace App\Modules\BaseModules\v1\VoucherConfig\Database\Seeders;

use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherClass;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherClassVersion;
use App\Modules\BaseModules\v1\VoucherConfig\Services\VoucherClassService;
use App\Modules\BaseModules\v1\VoucherConfig\Services\VoucherConfigTemplateService;
use App\Modules\BaseModules\v1\VoucherConfig\Services\VoucherConfigurationVersionService;
use App\Modules\BaseModules\v1\VoucherConfig\Services\VoucherNumberingService;
use App\Modules\BaseModules\v1\VoucherType\Models\VoucherType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class VoucherClassSeeder extends Seeder
{
    public function run(): void
    {
        /** @var VoucherClassService $classes */
        $classes = app(VoucherClassService::class);
        /** @var VoucherConfigurationVersionService $versions */
        $versions = app(VoucherConfigurationVersionService::class);
        /** @var VoucherNumberingService $numbering */
        $numbering = app(VoucherNumberingService::class);
        /** @var VoucherConfigTemplateService $templates */
        $templates = app(VoucherConfigTemplateService::class);

        foreach (VoucherType::query()->with('classificationGroup')->orderBy('name')->get() as $voucherType) {
            $companyId = $voucherType->origin === 'company' ? $voucherType->company_id : null;

            $class = VoucherClass::query()
                ->where('voucher_type_id', $voucherType->id)
                ->where('company_id', $companyId)
                ->where('code', 'DEFAULT')
                ->first();

            if (! $class) {
                $class = $classes->create($voucherType, $companyId, [
                    'name' => $voucherType->name.' Class',
                    'code' => 'DEFAULT',
                    'description' => 'Default class for '.$voucherType->name,
                    'is_default' => true,
                    'status' => 'active',
                    'capabilities' => $voucherType->capabilities,
                ]);
            } else {
                $updates = [];

                if (! $class->is_default) {
                    $updates['is_default'] = true;
                }

                if (empty($class->capabilities) && ! empty($voucherType->capabilities)) {
                    $updates['capabilities'] = $voucherType->capabilities;
                }

                if ($updates !== []) {
                    $class = $classes->update($class, $updates);
                }
            }

            if ($voucherType->default_class_id !== $class->id) {
                $voucherType->update(['default_class_id' => $class->id]);
            }

            $published = VoucherClassVersion::query()
                ->where('voucher_class_id', $class->id)
                ->where('status', VoucherClassVersion::STATUS_PUBLISHED)
                ->exists();

            if (! $published) {
                $configuration = $templates->build($voucherType->fresh('classificationGroup'));
                $draft = $versions->draftFor($class);
                $draft = $versions->updateDraft($draft, $configuration);
                $validated = $versions->validate($draft);

                if ($validated->status === VoucherClassVersion::STATUS_VALIDATED) {
                    $versions->publish($validated->fresh());
                }
            }

            $seriesCode = strtoupper((string) ($voucherType->code ?: Str::slug($voucherType->name, '_')));
            $seriesCode = preg_replace('/[^A-Z0-9_]/', '_', $seriesCode) ?: 'DEFAULT';
            $seriesCode = substr($seriesCode, 0, 50);

            $policy = $numbering->ensurePolicy($class, [
                'numbering_method' => 'automatic',
                'reset_frequency' => 'financial_year',
                'allocation_stage' => 'on_save',
                'gap_policy' => 'allow',
                'duplicate_policy' => 'deny',
                'allow_manual_override' => false,
            ]);

            $series = $numbering->upsertSeries($class, [
                'series_code' => $seriesCode,
                'prefix' => $seriesCode.'/{FY}/',
                'suffix' => '',
                'starting_number' => 1,
                'minimum_digits' => 5,
                'reset_frequency' => 'financial_year',
                'priority' => 10,
                'is_default' => true,
                'status' => 'active',
            ]);

            if ($policy->default_series_id !== $series->id) {
                $policy->update(['default_series_id' => $series->id]);
            }

            $this->ensureFallbackNumberRule($voucherType);
        }
    }

    /**
     * Keep the legacy voucher_nos rule available for the voucher number preview
     * shown on the voucher type configuration endpoint.
     */
    private function ensureFallbackNumberRule(VoucherType $voucherType): void
    {
        if (! Schema::connection('company')->hasTable('voucher_nos')) {
            return;
        }

        $connection = VoucherClass::query()->getConnection();
        $exists = $connection->table('voucher_nos')
            ->where('voucher_type_id', $voucherType->id)
            ->exists();

        if ($exists) {
            return;
        }

        $code = strtoupper((string) ($voucherType->code ?: 'VCH'));
        $connection->table('voucher_nos')->insert([
            'id' => (string) Str::uuid7(),
            'company_id' => $voucherType->company_id,
            'voucher_type_id' => $voucherType->id,
            'effective_from' => now()->startOfYear()->toDateString(),
            'format_pattern' => '{PREFIX}{FY_SHORT}/{SEQ}',
            'prefix' => substr($code, 0, 4).'-',
            'suffix' => '',
            'starting_number' => 1,
            'zero_padding' => 4,
            'reset_period' => 'YEARLY',
            'is_branch_wise' => false,
            'prevent_duplicates' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
