<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,          // 1. Roles primero (users depende de esto)
            UserSeeder::class,           // 2. Usuarios con sus roles
            RoboticsKitSeeder::class,    // 3. Kits (courses depende de esto)
            CourseSeeder::class,         // 4. Cursos (usa la factory, 100 registros)
        ]);
    }
}
