<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['name'=>'BIOCHEMISTRY','service_category'=>1,'issuereport'=>1,'require_sample_collection'=>1],
            ['name'=>'HAEMATOLOGY','service_category'=>2,'issuereport'=>1,'require_sample_collection'=>1],
            ['name'=>'MICROBIOLOGY','service_category'=>1,'issuereport'=>1,'require_sample_collection'=>1],
            ['name'=>'HISTOPATHOLOGY','service_category'=>3,'issuereport'=>1,'require_sample_collection'=>1],
            ['name'=>'SEROLOGY','service_category'=>4,'issuereport'=>1,'require_sample_collection'=>1],
            ['name'=>'HORMONES','service_category'=>4,'issuereport'=>1,'require_sample_collection'=>1],
        ];
        DB::table('departments')->insert($departments);
    }
}
