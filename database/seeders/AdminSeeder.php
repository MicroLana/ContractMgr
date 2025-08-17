<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'firstname' => 'Jaison',
            'lastname' => 'Chipuka',
            'mobile' => '+263785295589',
            'address' => '109 Enterprise Road, Highlands',
            'city' => 'Harare',
            'state' => 'Harare',
            'country' => 'Zimbabwe',
            'active' => true,
            'department' => 'Software',
            'email' => 'jaisonc@kenac.co.zw',
            'email_verified_at' => now(),
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'remember_token' => Str::random(10),
        ])->assignRole('administrator');
    }
}
