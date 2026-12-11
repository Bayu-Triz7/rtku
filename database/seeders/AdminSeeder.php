<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::truncate();

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'superadmin@gmail.com',
            'password' => bcrypt('12345678'),
            'remember_token' => Str::random(60),
        ]);

        $role_admin = Role::create(['name' => 'Super Admin']);
        $role_rt = Role::create(['name' => 'Ketua RT']);
        $role_bendahara = Role::create(['name' => 'Bendahara']);
        $role_sekretaris = Role::create(['name' => 'Sekretaris']);

        Permission::create(['name' => 'super_admin']);
        Permission::create(['name' => 'admin']);

        $role_admin->givePermissionTo('super_admin');
        $role_rt->givePermissionTo('admin');
        $role_bendahara->givePermissionTo('admin');
        $role_sekretaris->givePermissionTo('admin');

        $admin->assignRole('Super Admin');
    }
}