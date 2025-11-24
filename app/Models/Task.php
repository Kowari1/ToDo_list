<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\TaskStatus;

class Task extends Model
{
	use SoftDeletes;

	protected $fillable = [
		'title',
		'description',
		'project_id',
		'status_id',
		'user_id',
	];

	public function project() {
		return $this->belongsTo(Project::class);
	}

	public function status() {
		return $this->belongsTo(TaskStatus::class);
	}

	public function user()
    	{
        return $this->belongsTo(User::class);
    	}
}
