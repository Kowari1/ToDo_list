<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TaskStatus;

class TaskStatusSeeder extends Seeder
{
	public function run()
	{
			$statuses = [
			['name' => 'в ожидании'],
			['name' => 'в работе'],
			['name' => 'на проверке'],
			['name' => 'выполнено'],
			['name' => 'отменено'],
		];

		foreach ($statuses as $data) {
			TaskStatus::firstOrCreate(['name' => $data['name']], $data);
		}
	}
}
