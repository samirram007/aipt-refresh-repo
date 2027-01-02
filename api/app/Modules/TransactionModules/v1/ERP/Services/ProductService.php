<?php

namespace App\Modules\TransactionModules\v1\ERP\Services;

use App\Modules\CentralModule\v1\Company\Services\CompanyService;
use App\Modules\TransactionModules\v1\ERP\Contracts\ERPServiceInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductService implements ERPServiceInterface
{
    public function __construct(private CompanyService $companies) {}

    public function create(string $tenantId, string $companyId, array $data): object
    {
        $this->companies->assertAccessible($tenantId, $companyId);

        $id = (string) Str::uuid7();
        $record = [
            'id' => $id,
            'tenant_id' => $tenantId,
            'company_id' => $companyId,
            'sku' => $data['sku'],
            'name' => $data['name'],
            'unit_price' => $data['unit_price'] ?? '0.00',
            'tax_rate' => $data['tax_rate'] ?? '0.00',
            'is_service' => $data['is_service'] ?? false,
            'is_active' => $data['is_active'] ?? true,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        DB::connection('company')->table('erp_products')->insert($record);

        return (object) $record;
    }

    public function list(string $tenantId, ?string $companyId = null): array
    {
        $query = DB::connection('company')->table('erp_products')->where('tenant_id', $tenantId);
        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        return $query->orderBy('name')->get()->map(fn ($r) => (array) $r)->all();
    }

    public function find(string $tenantId, string $companyId, string $id): ?object
    {
        return DB::connection('company')->table('erp_products')
            ->where('tenant_id', $tenantId)
            ->where('company_id', $companyId)
            ->where('id', $id)
            ->first();
    }

    public function listPriceLists(string $tenantId, ?string $companyId = null): array
    {
        $query = DB::connection('company')->table('erp_price_lists')->where('tenant_id', $tenantId);
        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        return $query->get()->map(function ($list) {
            $items = DB::connection('company')->table('erp_price_list_items')
                ->where('price_list_id', $list->id)->get()->map(fn ($i) => (array) $i)->all();

            return array_merge((array) $list, ['items' => $items]);
        })->all();
    }
}
