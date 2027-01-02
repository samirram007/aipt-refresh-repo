<?php

namespace App\Providers;

use App\Modules\BaseModules\v1\AccountLedger\Models\AccountLedger;
use App\Modules\BaseModules\v1\Address\Models\Address;
use App\Modules\BaseModules\v1\Agent\Models\Agent;
use App\Modules\BaseModules\v1\Customer\Models\Customer;
use App\Modules\BaseModules\v1\DeliveryPlace\Models\DeliveryPlace;
use App\Modules\BaseModules\v1\Distributor\Models\Distributor;
use App\Modules\BaseModules\v1\Employee\Models\Employee;
use App\Modules\BaseModules\v1\StorageUnit\Models\StorageUnit;
use App\Modules\BaseModules\v1\Supplier\Models\Supplier;
use App\Modules\BaseModules\v1\Transporter\Models\Transporter;
use App\Modules\BaseModules\v1\User\Models\UserAccount;
use App\Modules\BaseModules\v1\Vendor\Models\Vendor;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Stable morph aliases used by account_ledgers, addresses and users.
        Relation::morphMap([
            'customer' => Customer::class,
            'supplier' => Supplier::class,
            'distributor' => Distributor::class,
            'transporter' => Transporter::class,
            'employee' => Employee::class,
            'vendor' => Vendor::class,
            'agent' => Agent::class,
            'delivery_place' => DeliveryPlace::class,
            'storage_unit' => StorageUnit::class,
            'user_account' => UserAccount::class,
            'address' => Address::class,
            'account_ledger' => AccountLedger::class,
        ]);
    }
}
