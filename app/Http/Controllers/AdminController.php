<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project;
use App\Models\Task;

class AdminController extends Controller
{
	public function index()
	{
		$users = User::withCount(['projects', 'tasks'])->get();
		return view('admin.users.index', compact('users'));
	}

	public function toggleBlock(User $user)
	{
		$user->is_blocked = !$user->is_blocked;
		$user->save();

		return back()->with('success', $user->is_blocked
			? "Пользователь {$user->name} заблокирован."
			: "Пользователь {$user->name} разблокирован.");
	}

	public function projects()
	{
		$projects = Project::with(['user', 'tasks'])->get();
		return view('admin.projects.index', compact('projects'));
	}

	public function tasks()
	{
		$tasks = Task::with(['project', 'user', 'status'])->get();
		return view('admin.tasks.index', compact('tasks'));
	}
}
