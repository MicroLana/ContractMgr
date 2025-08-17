<?php

namespace Database\Seeders;

use App\Models\Person;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PersonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Person::create([
            'user_id' => 1,
            'employee_code' => 'KCS2002',
            'firstname' => 'Gift',
            'middle_name' => 'Munyaradzi',
            'lastname' => 'Mugaragumbo',
            'mobile' => '+26378876679',
            'email' => 'giftm@kenac.co.zw',
            'department' => 'Software',
            'address' => '109 Enterprise Road, Highlands'
        ]);
    }
}
