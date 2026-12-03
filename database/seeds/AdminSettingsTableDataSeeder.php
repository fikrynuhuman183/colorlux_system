<?php

use Illuminate\Database\Seeder;

class AdminSettingsTableDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\AdminSettings::create(['name_company_name' => 'Zee Soft', 'phone' => '', 'email' => 'info@zeesoft.co', 'address' => '', 'date_format' => 'd/m/Y', 'currency' => 'USD', 'time_zone' => 'Asia/Colombo']);
    }
}
