<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Service;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    /**
     * Keterangan perubahan:
     * - Seed contoh services & customers.
     */
    public function run(): void
    {
        Service::firstOrCreate(['name'=>'Kiloan'], ['unit'=>'kg','base_price'=>10000,'is_active'=>true]);
        Service::firstOrCreate(['name'=>'Kemeja'], ['unit'=>'item','base_price'=>8000,'is_active'=>true]);
        Service::firstOrCreate(['name'=>'Bed Cover'], ['unit'=>'item','base_price'=>30000,'is_active'=>true]);

        Customer::firstOrCreate(['name'=>'Budi'], ['phone'=>'081234567890','address'=>'Jl. Melati 1']);
        Customer::firstOrCreate(['name'=>'Sari'], ['phone'=>'081298765432','address'=>'Jl. Kenanga 2']);
        Customer::firstOrCreate(['name'=>'Andi'], ['phone'=>null,'address'=>null]);
    }
}
