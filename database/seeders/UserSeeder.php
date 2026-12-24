<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Miguel Figaredo',
            'email' => 'mfigaredo@gmail.com',
            'password' => bcrypt('12345678'),
            'dni' => '12345678',
            'phone' => '987654321',
            'address' => 'Calle Falsa 123',
        ])->assignRole('Doctor');
    }
}
