<?php

namespace App\Http\Controllers;

use App\Models\TaskStatus;
use Illuminate\Http\Request;
use App\Support\Messages;
use App\Models\User;
use App\Models\Project;

class ProjectController extends Controller
{
	public function index()
	{
		$projects = Project::where('user_id', auth()->id())
			->with('tasks')
			->get();

		return view('projects.index', compact('projects'));
	}

	public function create()
	{
		return view('projects.create');
	}

	public function store(Request $request)
	{
		$validated = $request->validate([
			'name' => 'required|string|max:100',
			'description' => 'nullable|string',
		]);

		Project::create($validated + ['user_id' => auth()->id()]);

		return redirect()->route('projects.index')
          	->with('success', Messages::PROJECT_CREATED);
	}

	public function show(Project $project)
	{
		$this->authorizeProject($project);

		$filter = request('filter', 'all');

		$tasks = $project->tasks()
			->with('status')
			->when($filter === 'trashed', fn($q) => $q->onlyTrashed())
			->get();

		$statuses = TaskStatus::all();

		return view('projects.show', compact('project', 'tasks', 'statuses', 'filter'));
	}


	public function edit(Project $project)
	{
		$this->authorizeProject($project);
		return view('projects.edit', compact('project'));
	}

	public function update(Request $request, Project $project)
	{
		$this->authorizeProject($project);
		$project->update($request->validate([
			'name' => 'required|string|max:100',
			'description' => 'nullable|string',
		]));

		return redirect()->route('projects.show', $project)
			->with('success', Messages::PROJECT_UPDATED);
	}

	public function destroy(Project $project)
	{
		$this->authorizeProject($project);
		$project->delete();

		return redirect()->route('projects.index')
			->with('success', Messages::PROJECT_DELETED);
	}

	private function authorizeProject(Project $project) {
		$user = auth()->user();

		if ($project->user_id !== $user->id && !$user->is_admin) {
			abort(403);
		}
	}
}
