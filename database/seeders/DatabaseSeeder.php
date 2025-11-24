<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
		$this->call([
			TaskStatusSeeder::class,
			AdminUserSeeder::class,
		]);

		if (!User::where('email', 'test@example.com')->exists()) {
			User::factory()->create([
				'name' => 'Test User',
				'email' => 'test@example.com',
				'password' => bcrypt('password'),
			]);
		}
    }
}
