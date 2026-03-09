<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Obtener IDs de roles por nombre
        $adminRole   = Role::where('name', 'administrative')->first()->id;
        $teacherRole = Role::where('name', 'teacher')->first()->id;
        $studentRole = Role::where('name', 'student')->first()->id;

        DB::table('users')->insert([
            [
                'name'       => 'Admon',
                'email'      => 'admon@robotics.com',
                'password'   => Hash::make('Adm@2022'),
                'role_id'    => $adminRole,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Tecmilenio',
                'email'      => 'tecmilenio@robotics.com',
                'password'   => Hash::make('Adm@2022'),
                'role_id'    => $teacherRole,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Student',
                'email'      => 'student@robotics.com',
                'password'   => Hash::make('Adm@2022'),
                'role_id'    => $studentRole,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
