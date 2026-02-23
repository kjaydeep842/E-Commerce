<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::updateOrCreate(['key' => 'site_name'], [
            'value' => 'SHOPLARAVEL',
            'type' => 'text'
        ]);

        // site_logo is left null by default to use the stylized CSS logo
    }
}
