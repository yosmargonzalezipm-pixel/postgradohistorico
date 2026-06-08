<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);

        $user = User::create([
            'name' => 'Administrador',
            'email' => 'admin@postgrado.local',
            'password' => bcrypt('admin123'),
        ]);

        $user->assignRole($role);
    }
}
