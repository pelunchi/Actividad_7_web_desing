<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoboticsKitSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('robotics_kits')->insert([
            [
                'name'        => 'StarterKit',
                'description' => 'Basic kit for introduction to robotics and automation courses.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Educational Robotics Kit',
                'description' => 'Advanced kit designed for programming and robotics courses.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Kit5',
                'description' => 'Specialized kit for robot characteristics and design courses.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}

