<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
	use HasFactory, Notifiable, HasApiTokens;

	protected $fillable = [
		'name',
		'email',
		'password',
		'is_admin',
		'is_blocked',
	];

	protected $hidden = [
		'password',
		'remember_token',
	];

	protected $casts = [
		'email_verified_at' => 'datetime',
		'is_admin' => 'boolean',
		'is_blocked' => 'boolean',
	];

	public function projects()
	{
		return $this->hasMany(Project::class);
	}

	public function tasks()
	{
		return $this->hasMany(Task::class);
	}
}
