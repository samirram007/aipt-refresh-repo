<?php

namespace Tests\Feature;

use App\Modules\CentralModule\v1\AppModule\Models\AppModule;
use App\Modules\CentralModule\v1\AppModuleFeature\Models\AppModuleFeature;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyDatabaseConnection;
use App\Modules\CentralModule\v1\Company\Models\CompanyModule;
use App\Modules\CentralModule\v1\Company\Models\CompanyUser;
use App\Modules\CentralModule\v1\Company\Models\FiscalYearRegistry;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\CentralModule\v1\CompanyType\Models\CompanyType;
use App\Modules\CentralModule\v1\Country\Models\Country;
use App\Modules\CentralModule\v1\Currency\Models\Currency;
use App\Modules\CentralModule\v1\GstRegistrationType\Models\GstRegistrationType;
use App\Modules\CentralModule\v1\HsnSacCode\Models\HsnSacCode;
use App\Modules\CentralModule\v1\Language\Models\Language;
use App\Modules\CentralModule\v1\Platform\Models\PlatformUser;
use App\Modules\CentralModule\v1\Platform\Models\TenantDomain;
use App\Modules\CentralModule\v1\Platform\Models\TenantUser;
use App\Modules\CentralModule\v1\State\Models\State;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class CentralModelConnectionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('migrate', [
            '--database' => 'central',
            '--path' => 'database/migrations',
            '--force' => true,
        ]);
    }

    /**
     * @return array<int, class-string<Model>>
     */
    private function centralModels(): array
    {
        return [
            AppModule::class,
            AppModuleFeature::class,
            Company::class,
            CompanyDatabaseConnection::class,
            CompanyModule::class,
            CompanyUser::class,
            FiscalYearRegistry::class,
            PlatformCompany::class,
            CompanyType::class,
            Country::class,
            Currency::class,
            GstRegistrationType::class,
            HsnSacCode::class,
            Language::class,
            PlatformUser::class,
            TenantDomain::class,
            TenantUser::class,
            State::class,
        ];
    }

    public function test_every_central_module_model_uses_the_central_connection(): void
    {
        foreach ($this->centralModels() as $class) {
            $model = new $class;

            $this->assertSame('central', $model->getConnectionName(), $class.' must use the central connection.');
            $this->assertNotSame('', $model->getTable(), $class.' must define or derive a table.');
        }
    }

    public function test_central_models_resolve_their_columns(): void
    {
        foreach ($this->centralModels() as $class) {
            $model = new $class;

            $this->assertTrue(
                $model->getConnection()->getSchemaBuilder()->hasTable($model->getTable()),
                $class.' table '.$model->getTable().' must exist in the central database.',
            );
        }
    }
}
