<?php

namespace App\Modules\BaseModules\v1\Setting\Database\Seeders;

use App\Modules\BaseModules\v1\Setting\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::create(['property' => 'sample_setting', 'value' => 'Sample Setting']);
    }
}
