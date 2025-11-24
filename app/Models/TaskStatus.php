<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskStatus extends Model
{
	public const PENDING = 'в ожидании';
	public const IN_PROGRESS = 'в работе';
	public const REVIEW = 'на проверке';
	public const COMPLETED = 'выполнено';
	public const CANCELLED = 'отменено';

	public static function completedId(): ?int
	{
		return self::idByName(self::COMPLETED);
	}

	public static function idByName(string $name): ?int
	{
		return self::where('name', $name)->value('id');
	}

	protected $fillable = [
		'name',
	];

	public function tasks() {
		return $this->hasMany(Task::class);
	}
}
