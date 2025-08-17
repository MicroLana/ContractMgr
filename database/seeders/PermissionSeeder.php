<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Permission::create(['name' => 'contract:write'])->assignRole('administrator');
        Permission::create(['name' => 'contract:read'])->assignRole('administrator');
        Permission::create(['name' => 'company:write'])->assignRole('administrator');
        Permission::create(['name' => 'company:read'])->assignRole('administrator');
        Permission::create(['name' => 'employee:write'])->assignRole('administrator');
        Permission::create(['name' => 'employee:read'])->assignRole('administrator');
        Permission::create(['name' => 'staff_loan:write'])->assignRole('administrator');
        Permission::create(['name' => 'staff_loan:read'])->assignRole('administrator');
        Permission::create(['name' => 'vehicle:write'])->assignRole('administrator');
        Permission::create(['name' => 'vehicle:read'])->assignRole('administrator');
        Permission::create(['name' => 'training:write'])->assignRole('administrator');
        Permission::create(['name' => 'training:read'])->assignRole('administrator');
        Permission::create(['name' => 'person:write'])->assignRole('administrator');
        Permission::create(['name' => 'person:read'])->assignRole('administrator');
        Permission::create(['name' => 'category:write'])->assignRole('administrator');
        Permission::create(['name' => 'category:read'])->assignRole('administrator');
        Permission::create(['name' => 'contact:write'])->assignRole('administrator');
        Permission::create(['name' => 'contact:read'])->assignRole('administrator');
    }
}
