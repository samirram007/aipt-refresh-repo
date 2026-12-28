<?php

namespace App\Modules\BaseModules\v1\Vehicle\Database\Seeders;

use App\Modules\BaseModules\v1\Transporter\Models\Transporter;
use App\Modules\BaseModules\v1\Vehicle\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $transporterId = Transporter::query()->value('id');
        if (! $transporterId) {
            return;
        }

        Vehicle::create([
            'transporter_id' => $transporterId,
            'vehicle_number' => 'MH-00-AA-0000',
            'status' => 'active',
        ]);
    }
}
