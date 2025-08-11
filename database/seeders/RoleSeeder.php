<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder {
    public function run() {
        Role::firstOrCreate(['name' => 'Admin']);
        Role::firstOrCreate(['name' => 'Manager']);
        Role::firstOrCreate(['name' => 'Employee']);

        // create admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password')
            ]
        );
        $admin->assignRole('Admin');

         // create Manager
        $manager = User::firstOrCreate(
            ['email' => 'faez@gmail.com'],
            [
                'name' => 'Manager',
                'password' => Hash::make('password')
            ]
        );
        $manager->assignRole('Manager');

         // create Employee
        $employee = User::firstOrCreate(
            ['email' => 'nasirch861@gmail.com'],
            [
                'name' => 'Employee',
                'password' => Hash::make('password')
            ]
        );
        $employee->assignRole('Employee');
    }
}
