<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ShuttleVehicle;

class ShuttleVehicleSeeder extends Seeder
{
    public function run(): void
    {
        // คันที่ 1: จุดรับ-ส่ง อาคาร 35 คณะวิทยาการคอมพิวเตอร์และเทคโนโลยีสารสนเทศ
        ShuttleVehicle::create([
            'code' => 'RBRU-SB01',
            'size' => 20,
            'active_status' => 'running',
            'current_lat' => 12.6629910,
            'current_long' => 102.1041180,
        ]);

        // คันที่ 2: จุดรับ-ส่ง บริเวณอาคาร 36
        ShuttleVehicle::create([
            'code' => 'RBRU-SB02',
            'size' => 20,
            'active_status' => 'running',
            'current_lat' => 12.6638476,
            'current_long' => 102.1031210,
        ]);

        // คันที่ 3: จอดพักรอให้บริการ บริเวณอาคาร 40
        ShuttleVehicle::create([
            'code' => 'RBRU-SB03',
            'size' => 14,
            'active_status' => 'hold',
            'current_lat' => 12.6621693,
            'current_long' => 102.1042325,
        ]);
    }
}
