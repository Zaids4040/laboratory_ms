<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class ServicecategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            ['name'=>'Laboratory'],
            ['name'=>'X-Ray'],
            ['name'=>'ULTRASOUND'],
            ['name'=>'ECG'],
            ['name'=>'CT Scan'],
            ['name'=>'MRI'],
            ['name'=>'O.P.D'],
            ['name'=>'Discount Card'],
            ['name'=>'Other'],
        ];
        DB::table('servicecategories')->insert($services);
    }
}
