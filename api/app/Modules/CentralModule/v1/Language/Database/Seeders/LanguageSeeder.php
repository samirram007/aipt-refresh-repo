<?php

namespace App\Modules\CentralModule\v1\Language\Database\Seeders;

use App\Modules\CentralModule\v1\Language\Models\Language;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    public function run(): void
    {
        $languages = [
            ['name' => 'English', 'code' => 'en', 'locale' => 'en', 'direction' => 'ltr', 'flag' => 'gb', 'is_default' => true],
            ['name' => 'Hindi', 'code' => 'hi', 'locale' => 'hi_IN', 'direction' => 'ltr', 'flag' => 'in', 'is_default' => false],
            ['name' => 'Bengali', 'code' => 'bn', 'locale' => 'bn_IN', 'direction' => 'ltr', 'flag' => 'in', 'is_default' => false],
            ['name' => 'Telugu', 'code' => 'te', 'locale' => 'te_IN', 'direction' => 'ltr', 'flag' => 'in', 'is_default' => false],
            ['name' => 'Marathi', 'code' => 'mr', 'locale' => 'mr_IN', 'direction' => 'ltr', 'flag' => 'in', 'is_default' => false],
            ['name' => 'Tamil', 'code' => 'ta', 'locale' => 'ta_IN', 'direction' => 'ltr', 'flag' => 'in', 'is_default' => false],
            ['name' => 'Urdu', 'code' => 'ur', 'locale' => 'ur_PK', 'direction' => 'rtl', 'flag' => 'pk', 'is_default' => false],
            ['name' => 'Gujarati', 'code' => 'gu', 'locale' => 'gu_IN', 'direction' => 'ltr', 'flag' => 'in', 'is_default' => false],
            ['name' => 'Kannada', 'code' => 'kn', 'locale' => 'kn_IN', 'direction' => 'ltr', 'flag' => 'in', 'is_default' => false],
            ['name' => 'Malayalam', 'code' => 'ml', 'locale' => 'ml_IN', 'direction' => 'ltr', 'flag' => 'in', 'is_default' => false],
            ['name' => 'Punjabi', 'code' => 'pa', 'locale' => 'pa_IN', 'direction' => 'ltr', 'flag' => 'in', 'is_default' => false],
            ['name' => 'Nepali', 'code' => 'ne', 'locale' => 'ne_NP', 'direction' => 'ltr', 'flag' => 'np', 'is_default' => false],
            ['name' => 'Sinhala', 'code' => 'si', 'locale' => 'si_LK', 'direction' => 'ltr', 'flag' => 'lk', 'is_default' => false],
        ];

        foreach ($languages as $language) {
            Language::updateOrCreate(['code' => $language['code']], $language);
        }
    }
}
