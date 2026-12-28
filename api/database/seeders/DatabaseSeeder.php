<?php

namespace Database\Seeders;

use App\Modules\CentralModule\v1\CompanyType\Database\Seeders\CompanyTypeSeeder;
use App\Modules\CentralModule\v1\Country\Database\Seeders\CountrySeeder;
use App\Modules\CentralModule\v1\Currency\Database\Seeders\CurrencySeeder;
use App\Modules\CentralModule\v1\GstRegistrationType\Database\Seeders\GstRegistrationTypeSeeder;
use App\Modules\CentralModule\v1\HsnSacCode\Database\Seeders\HsnSacCodeSeeder;
use App\Modules\CentralModule\v1\Language\Database\Seeders\LanguageSeeder;
use App\Modules\CentralModule\v1\Platform\Database\Seeders\PlatformUserSeeder;
use App\Modules\CentralModule\v1\State\Database\Seeders\StateSeeder;
use App\Modules\CentralModule\v1\UniqueQuantityCode\Database\Seeders\UniqueQuantityCodeSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PlatformUserSeeder::class,
            CountrySeeder::class,
            StateSeeder::class,
            LanguageSeeder::class,
            CurrencySeeder::class,
            CompanyTypeSeeder::class,
            GstRegistrationTypeSeeder::class,
            HsnSacCodeSeeder::class,
            UniqueQuantityCodeSeeder::class,
            SampleDataSeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}
