<?php

namespace Tests\Feature;

use App\Modules\TenantModules\v1\AccountGroup\Models\AccountGroup;
use App\Modules\TenantModules\v1\AccountLedger\Models\AccountLedger;
use App\Modules\TenantModules\v1\VoucherCategory\Models\VoucherCategory;
use App\Modules\TenantModules\v1\VoucherConfig\Models\VoucherClass;
use App\Modules\TenantModules\v1\VoucherConfig\Models\VoucherClassificationGroup;
use App\Modules\TenantModules\v1\VoucherConfig\Models\VoucherClassVersion;
use App\Modules\TenantModules\v1\VoucherConfig\Services\LedgerAllocationService;
use App\Modules\TenantModules\v1\VoucherConfig\Services\LedgerEligibilityService;
use App\Modules\TenantModules\v1\VoucherConfig\Services\RoundOffService;
use App\Modules\TenantModules\v1\VoucherConfig\Services\VoucherCalculationService;
use App\Modules\TenantModules\v1\VoucherConfig\Services\VoucherClassService;
use App\Modules\TenantModules\v1\VoucherConfig\Services\VoucherConfigurationResolver;
use App\Modules\TenantModules\v1\VoucherConfig\Services\VoucherConfigurationVersionService;
use App\Modules\TenantModules\v1\VoucherConfig\Services\VoucherEntrySchemaService;
use App\Modules\TenantModules\v1\VoucherConfig\Services\VoucherNumberingService;
use App\Modules\TenantModules\v1\VoucherConfig\Services\VoucherTypeCustomizationService;
use App\Modules\TenantModules\v1\VoucherType\Models\VoucherType;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class VoucherConfigFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('migrate', ['--database' => 'tenant', '--path' => 'database/module_migrations/master', '--force' => true]);
        Artisan::call('migrate', ['--database' => 'central', '--path' => 'database/migrations', '--force' => true]);
    }

    private function makeType(string $name = 'Sales'): VoucherType
    {
        $category = VoucherCategory::query()->create([
            'name' => 'Sales '.Str::random(4),
            'code' => 'S'.Str::upper(Str::random(6)),
        ]);

        return VoucherType::query()->create([
            'name' => $name.' '.Str::random(4),
            'code' => 'T'.Str::upper(Str::random(6)),
            'voucher_category_id' => $category->id,
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function configuration(array $overrides = []): array
    {
        return array_replace_recursive([
            'entry_screen' => [
                'components' => [
                    ['component_key' => 'party_ledger', 'enabled' => true, 'required' => true, 'position' => 1],
                    ['component_key' => 'item_grid', 'enabled' => true, 'required' => true, 'position' => 2],
                    ['component_key' => 'quantity', 'enabled' => true, 'required' => true, 'position' => 3],
                    ['component_key' => 'tax_details', 'enabled' => true, 'required' => false, 'position' => 4],
                ],
            ],
            'ledger_rules' => ['rules' => []],
            'ledger_defaults' => [],
            'mandatory_ledgers' => [],
            'allocations' => [],
            'automatic_entries' => [],
            'tax' => [
                'mode' => 'exclusive',
                'components' => [
                    ['code' => 'CGST', 'rate' => '9'],
                    ['code' => 'SGST', 'rate' => '9'],
                ],
            ],
            'round_off' => ['enabled' => true, 'precision' => 2, 'method' => 'half_up', 'max_difference' => '1.00'],
            'inventory' => ['effect' => 'mandatory', 'stock_direction' => 'out', 'require_warehouse' => true],
            'numbering' => ['method' => 'automatic', 'reset_frequency' => 'financial_year', 'allocation_stage' => 'on_save'],
            'validation' => ['must_balance' => true, 'allow_zero_value' => false, 'require_party' => true],
            'posting' => ['auto_post' => false],
        ], $overrides);
    }

    private function makePublishedClass(VoucherType $type, array $configuration): VoucherClass
    {
        /** @var VoucherClassService $classes */
        $classes = app(VoucherClassService::class);
        /** @var VoucherConfigurationVersionService $versions */
        $versions = app(VoucherConfigurationVersionService::class);

        $class = $classes->create($type, null, ['name' => 'Local GST Sales', 'code' => 'LGS', 'is_default' => true]);
        $draft = $versions->createDraft($class, $configuration);
        $versions->validate($draft);
        $versions->publish($draft->fresh());

        return $class->fresh();
    }

    public function test_system_classifications_are_seeded(): void
    {
        $codes = VoucherClassificationGroup::query()
            ->pluck('code')
            ->all();

        foreach (['accounting', 'inventory', 'orders', 'payroll'] as $code) {
            $this->assertContains($code, $codes);
        }
    }

    public function test_draft_validate_publish_and_resolve_configuration(): void
    {
        $type = $this->makeType();
        $class = $this->makePublishedClass($type, $this->configuration());

        $version = VoucherClassVersion::query()
            ->where('voucher_class_id', $class->id)
            ->firstOrFail();

        $this->assertSame(VoucherClassVersion::STATUS_PUBLISHED, $version->status);
        $this->assertNotNull($version->published_at);

        $resolved = app(VoucherConfigurationResolver::class)
            ->resolve($type, $class);

        $components = $resolved['configuration']['entry_screen']['components'];
        $this->assertCount(4, $components);
        $this->assertSame('party_ledger', $components[0]['component_key']);
        $this->assertTrue($components[0]['required']);
        $this->assertSame('CGST', $resolved['configuration']['tax']['components'][0]['code']);
        $this->assertSame($version->id, $resolved['meta']['voucher_class_version_id']);
    }

    public function test_validation_rejects_unknown_components_and_locked_invariants(): void
    {
        $type = $this->makeType();
        /** @var VoucherClassService $classes */
        $classes = app(VoucherClassService::class);
        /** @var VoucherConfigurationVersionService $versions */
        $versions = app(VoucherConfigurationVersionService::class);

        $class = $classes->create($type, null, ['name' => 'Broken', 'code' => 'BRK']);

        $configuration = $this->configuration([
            'entry_screen' => ['components' => [
                ['component_key' => 'not_a_component', 'enabled' => true, 'position' => 1],
            ]],
            'validation' => ['must_balance' => false],
        ]);

        $draft = $versions->createDraft($class, $configuration);
        $validated = $versions->validate($draft);

        $paths = array_column($validated->validation_errors, 'path');
        $this->assertContains('entry_screen.components.0.component_key', $paths);
        // The locked invariant is not taken from the draft.
        $this->assertNotContains('validation.must_balance', $paths);
        $this->assertSame(VoucherClassVersion::STATUS_DRAFT, $validated->status);
    }

    public function test_published_version_is_immutable_and_superseded_on_publish(): void
    {
        $type = $this->makeType();
        $class = $this->makePublishedClass($type, $this->configuration());

        $first = VoucherClassVersion::query()->where('voucher_class_id', $class->id)->firstOrFail();

        try {
            app(VoucherConfigurationVersionService::class)->updateDraft($first, []);
            $this->fail('Published configuration was edited.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('immutable', $exception->getMessage());
        }

        $second = app(VoucherConfigurationVersionService::class)->createDraft($class, $this->configuration([
            'numbering' => ['method' => 'manual'],
        ]));
        app(VoucherConfigurationVersionService::class)->validate($second);
        app(VoucherConfigurationVersionService::class)->publish($second->fresh());

        $this->assertSame(VoucherClassVersion::STATUS_SUPERSEDED, $first->fresh()->status);
        $this->assertSame(VoucherClassVersion::STATUS_PUBLISHED, $second->fresh()->status);
    }

    public function test_company_type_customization_does_not_change_system_type(): void
    {
        $type = $this->makeType('Customizable');
        $originalName = $type->name;

        $override = app(VoucherTypeCustomizationService::class)->customize($type, 'company-1', [
            'name' => 'Company Sales',
            'settings' => ['tax' => ['mode' => 'inclusive']],
        ]);

        $this->assertSame('Company Sales', $override->name);
        $this->assertSame($originalName, $type->fresh()->name);

        $class = $this->makePublishedClass($type, $this->configuration());
        $resolved = app(VoucherConfigurationResolver::class)
            ->resolve($type, $class, 'company-1');

        // Class configuration still wins over the type override.
        $this->assertSame('exclusive', $resolved['configuration']['tax']['mode']);
    }

    public function test_ledger_eligibility_rules_and_precedence(): void
    {
        $group = AccountGroup::query()->create(['name' => 'Sundry Debtors', 'code' => 'SD']);
        $excludedGroup = AccountGroup::query()->create(['name' => 'Bank', 'code' => 'BNK']);

        $customer = AccountLedger::query()->create([
            'name' => 'Customer A',
            'code' => 'CUS-A',
            'account_group_id' => $group->id,
        ]);
        $bank = AccountLedger::query()->create([
            'name' => 'Bank A',
            'code' => 'BNK-A',
            'account_group_id' => $excludedGroup->id,
        ]);

        $eligibility = app(LedgerEligibilityService::class);

        $config = $this->configuration([
            'ledger_rules' => ['rules' => [
                ['type' => 'exclude_group', 'group_id' => $excludedGroup->id, 'priority' => 10],
            ]],
        ]);

        $this->assertTrue($eligibility->isEligible($customer->id, $config));
        $this->assertFalse($eligibility->isEligible($bank->id, $config));

        $onlyCustomer = $this->configuration([
            'ledger_rules' => ['rules' => [
                ['type' => 'include_ledger', 'ledger_id' => $customer->id, 'priority' => 10],
                ['type' => 'exclude_group', 'group_id' => $excludedGroup->id, 'priority' => 20],
            ]],
        ]);

        $this->assertTrue($eligibility->isEligible($customer->id, $onlyCustomer));
        $this->assertFalse($eligibility->isEligible($bank->id, $onlyCustomer));

        $allowed = $eligibility->allowedLedgers($config)->pluck('id')->all();
        $this->assertContains($customer->id, $allowed);
        $this->assertNotContains($bank->id, $allowed);
    }

    public function test_calculation_tax_round_off_and_allocation(): void
    {
        $config = $this->configuration();
        $config['round_off']['precision'] = 0;
        $config['round_off']['max_difference'] = '1.00';

        $result = app(VoucherCalculationService::class)->calculate([
            ['quantity' => '2', 'rate' => '100.00'],
            ['quantity' => '1', 'rate' => '50.50'],
        ], $config);

        // Taxable 250.50, CGST 22.55, SGST 22.55, total 295.60 -> rounded to 296.
        $this->assertSame('250.50', $result['stages']['taxable']);
        $this->assertSame('45.10', $result['stages']['tax']);
        $this->assertSame('295.60', $result['stages']['total']);
        $this->assertSame('0.40', $result['stages']['round_off']);
        $this->assertSame('296.00', $result['stages']['payable']);

        $allocations = app(LedgerAllocationService::class)->distribute('100.00', [
            ['id' => 'a', 'method' => 'percentage', 'percentage' => '33.33', 'priority' => 1],
            ['id' => 'b', 'method' => 'percentage', 'percentage' => '33.33', 'priority' => 2],
            ['id' => 'c', 'method' => 'percentage', 'percentage' => '33.34', 'priority' => 3],
        ]);

        $this->assertSame('33.33', $allocations[0]['amount']);
        $this->assertSame('33.33', $allocations[1]['amount']);
        $this->assertSame('33.34', $allocations[2]['amount']);

        $total = array_reduce($allocations, fn ($carry, $row) => bcadd($carry, $row['amount'], 2), '0');
        $this->assertSame('100.00', $total);
    }

    public function test_round_off_methods_are_deterministic(): void
    {
        $rounding = app(RoundOffService::class);

        $this->assertSame('2.57', $rounding->round('2.565', 2, 'half_up'));
        $this->assertSame('2.56', $rounding->round('2.565', 2, 'half_even'));
        $this->assertSame('2.56', $rounding->round('2.569', 2, 'truncate'));
        $this->assertSame('2.57', $rounding->round('2.561', 2, 'ceiling'));
        $this->assertSame('-2.57', $rounding->round('-2.565', 2, 'half_up'));
    }

    public function test_entry_schema_returns_components_ledgers_and_numbering_preview(): void
    {
        $type = $this->makeType();
        $class = $this->makePublishedClass($type, $this->configuration());

        $series = app(VoucherNumberingService::class)->upsertSeries($class, [
            'series_code' => 'LGS',
            'prefix' => 'LGS/{FY}/',
            'starting_number' => 1,
            'minimum_digits' => 5,
            'reset_frequency' => 'financial_year',
            'is_default' => true,
        ]);

        app(VoucherNumberingService::class)->ensurePolicy($class, [
            'numbering_method' => 'automatic',
            'reset_frequency' => 'financial_year',
        ]);

        $schema = app(VoucherEntrySchemaService::class)->build($type, $class, null, [
            'fiscal_year_label' => '2026-27',
            'date' => '2026-05-10',
        ]);

        $keys = array_column($schema['components'], 'component_key');
        $this->assertContains('party_ledger', $keys);
        $this->assertContains('tax_details', $keys);
        $this->assertSame('LGS/2026-27/00001', $schema['numbering']['preview']);
        $this->assertTrue($schema['numbering']['preview_only']);
        $this->assertSame($series->id, $schema['numbering']['resolved_series_id']);
        $this->assertSame($class->id, $schema['voucher_class']['id']);
    }

    public function test_numbering_is_sequential_unique_and_preview_does_not_allocate(): void
    {
        $type = $this->makeType();
        $class = $this->makePublishedClass($type, $this->configuration());

        $numbering = app(VoucherNumberingService::class);
        $numbering->ensurePolicy($class, ['numbering_method' => 'automatic']);
        $series = $numbering->upsertSeries($class, [
            'series_code' => 'S1',
            'prefix' => 'LGS/{FY}/',
            'starting_number' => 1,
            'minimum_digits' => 5,
            'reset_frequency' => 'financial_year',
            'is_default' => true,
        ]);

        $context = ['fiscal_year_label' => '2026-27', 'date' => '2026-05-10'];

        $this->assertSame('LGS/2026-27/00001', $numbering->preview($series, $context));

        $numbers = [];

        for ($i = 0; $i < 20; $i++) {
            $numbers[] = $numbering->allocate($class, $context)['number'];
        }

        $this->assertCount(20, array_unique($numbers));
        $this->assertSame('LGS/2026-27/00001', $numbers[0]);
        $this->assertSame('LGS/2026-27/00020', $numbers[19]);
        $this->assertSame('LGS/2026-27/00021', $numbering->preview($series, $context));
    }

    public function test_numbering_reset_scope_and_manual_override_policy(): void
    {
        $type = $this->makeType();
        $class = $this->makePublishedClass($type, $this->configuration());

        $numbering = app(VoucherNumberingService::class);
        $numbering->ensurePolicy($class, ['numbering_method' => 'automatic', 'allow_manual_override' => false]);
        $series = $numbering->upsertSeries($class, [
            'series_code' => 'S2',
            'prefix' => 'INV/',
            'starting_number' => 1,
            'minimum_digits' => 3,
            'reset_frequency' => 'calendar_year',
            'is_default' => true,
        ]);

        $first = $numbering->allocate($class, ['date' => '2026-01-10'])['number'];
        $second = $numbering->allocate($class, ['date' => '2027-01-10'])['number'];

        $this->assertSame('INV/001', $first);
        $this->assertSame('INV/001', $second);

        try {
            $numbering->allocate($class, ['date' => '2027-02-10'], ['manual_number' => 'ADJ-9']);
            $this->fail('Manual number was accepted without permission.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('Manual numbering is not allowed', $exception->getMessage());
        }

        $numbering->ensurePolicy($class, ['numbering_method' => 'automatic', 'allow_manual_override' => true]);
        $manual = $numbering->allocate($class, ['date' => '2027-02-10'], ['manual_number' => 'ADJ-9']);

        $this->assertSame('ADJ-9', $manual['number']);
        $this->assertTrue($manual['allocation']->is_manual);
        $this->assertDatabaseHas('voucher_numbering_audit_logs', [
            'allocation_id' => $manual['allocation']->id,
            'action' => 'number_allocated_manually',
        ], 'tenant');
    }

    public function test_numbering_series_selection_is_deterministic_for_branch(): void
    {
        $type = $this->makeType();
        $class = $this->makePublishedClass($type, $this->configuration());

        $numbering = app(VoucherNumberingService::class);
        $branchA = (string) Str::uuid7();
        $branchB = (string) Str::uuid7();

        $numbering->upsertSeries($class, [
            'series_code' => 'KOL',
            'prefix' => 'KOL/',
            'branch_id' => $branchA,
            'priority' => 10,
            'minimum_digits' => 3,
        ]);
        $numbering->upsertSeries($class, [
            'series_code' => 'DEL',
            'prefix' => 'DEL/',
            'branch_id' => $branchB,
            'priority' => 10,
            'minimum_digits' => 3,
        ]);

        $numberA = $numbering->allocate($class, ['branch_id' => $branchA, 'date' => '2026-05-01'])['number'];
        $numberB = $numbering->allocate($class, ['branch_id' => $branchB, 'date' => '2026-05-01'])['number'];

        $this->assertStringStartsWith('KOL/', $numberA);
        $this->assertStringStartsWith('DEL/', $numberB);
    }
}
