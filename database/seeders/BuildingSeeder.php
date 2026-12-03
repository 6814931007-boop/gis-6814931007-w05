<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BuildingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('building')->insert([
            [
                'code' => '4',
                'name_th' => 'อาคาร 4',
                'name_en' => 'Building 4',
                'description' => 'อาคาร 4 เป็นอาคารหลักของคณะเทคโนโลยีดิจิทัล',
                'image_path' => '',
                'latitude' => 12.66299163732378,
                'longitude' => 102.10394764032985,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '35',
                'name_th' => 'อาคาร 35',
                'name_en' => 'Building 35',
                'description' => 'อาคารเรียนรวมเฉลิมพระเกียรติฯ มหาวิทยาลัยราชภัฏรำไพพรรณี',
                'image_path' => '',
                'latitude' => 12.66474335689522,
                'longitude' => 102.10367443439696,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
