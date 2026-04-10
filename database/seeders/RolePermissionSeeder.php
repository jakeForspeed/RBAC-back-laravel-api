<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'view users', 'create users', 'edit users', 'delete users',
            'view posts', 'create posts', 'edit posts', 'delete posts', 'publish posts',
            'view reports', 'export reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $manager = Role::firstOrCreate(['name' => 'Manager']);
        $staff = Role::firstOrCreate(['name' => 'Staff']);
        $user = Role::firstOrCreate(['name' => 'User']);

        $superAdmin->givePermissionTo(Permission::all());

        $admin->givePermissionTo([
            'view users','create users','edit users','delete users',
            'view posts','create posts','edit posts','delete posts','publish posts',
            'view reports','export reports'
        ]);

        $manager->givePermissionTo([
            'view users',
            'view posts','create posts','edit posts',
            'view reports'
        ]);

        $staff->givePermissionTo([
            'view posts','create posts','edit posts'
        ]);

        $user->givePermissionTo([
            'view posts'
        ]);


        $userUser = User::firstOrCreate([
            'name' => 'Super Admin',
            'email' => 'super@gmail.com',
            'password' => bcrypt('12345'),
        ])
        ->assignRole('Super Admin');

        $userUser = User::firstOrCreate([
            'name' => 'Admin Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('12345'),
        ])
        ->assignRole('Admin');

        $userUser = User::firstOrCreate([
            'name' => 'Manager Jane',
            'email' => 'manager@gmail.com',
            'password' => bcrypt('12345'),
        ])
        ->assignRole('Manager');

        $userUser = User::firstOrCreate([
            'name' => 'Staff Bob',
            'email' => 'staff@gmail.com',
            'password' => bcrypt('12345'),
        ])
        ->assignRole('Staff');

        $userUser = User::firstOrCreate([
            'name' => 'User Alice',
            'email' => 'user@gmail.com',
            'password' => bcrypt('12345'),
        ])
        ->assignRole('User');


    }
}
