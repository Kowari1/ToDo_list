<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
	public function run(): void
	{
		if (!User::where('email', 'admin@example.com')->exists()) {
			User::create([
				'name' => 'Администратор',
				'email' => 'admin@example.com',
				'password' => Hash::make('password'),
				'is_admin' => true,
				'is_blocked' => false,
			]);
		} else {
			$this->command->warn('Админ уже существует');
		}
	}
}
