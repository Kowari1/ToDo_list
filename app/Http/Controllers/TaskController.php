<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskStatus;

class TaskController extends Controller
{
	public function index(Project $project)
	{
		$this->authorizeProject($project);

		$filter = request('filter', 'all');

		$query = $project->tasks()->with('status');

		if ($filter === 'active') {
			$query->where('status_id', '!=', TaskStatus::where('name', 'выполнено')->first()?->id);
		} elseif ($filter === 'completed') {
			$query->where('status_id', TaskStatus::where('name', 'выполнено')->first()?->id);
		} elseif ($filter === 'trashed') {
			$query->onlyTrashed();
		}

		$tasks = $query->get();
		$statuses = TaskStatus::all();

		return view('projects.show', compact('project', 'tasks', 'statuses', 'filter'));
	}

	public function create()
	{
		//
	}

	public function store(Request $request, Project $project)
	{
		$this->authorizeProject($project);

		$validated = $request->validate([
			'title' => 'required|string|max:255',
			'description' => 'nullable|string',
			'status_id' => 'required|exists:task_statuses,id',
		]);

		$project->tasks()->create($validated + [
			'user_id' => auth()->id()
		]);

		return redirect()->route('projects.show', $project)
			->with('success', 'Задача добавлена');
	}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
		$this->authorizeProject($project);

		$filter = request('filter', 'all');

		$tasks = $project->tasks()->with('status');

		if ($filter === 'active') {
			$completedId = TaskStatus::where('name', 'выполнено')->first()?->id;
			$tasks->where('status_id', '!=', $completedId);
		} elseif ($filter === 'completed') {
			$completedId = TaskStatus::where('name', 'выполнено')->first()?->id;
			$tasks->where('status_id', $completedId);
		} elseif ($filter === 'trashed') {
			$tasks = $tasks->onlyTrashed();
		}

		$tasks = $tasks->get();
		$statuses = TaskStatus::all();

		return view('projects.show', compact('project', 'tasks', 'statuses', 'filter'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
	public function update(Request $request, Project $project, Task $task)
	{
		$this->authorizeProject($project);
		if ($task->project_id !== $project->id) abort(403);

		$task->update($request->validate([
			'title' => 'required|string|max:255',
			'description' => 'nullable|string',
			'status_id' => 'required|exists:task_statuses,id',
		]));

		return redirect()->route('projects.show', $project)
			->with('success', 'Задача обновлена');
	}

	public function updateStatus(Request $request, Task $task)
	{
		if ($task->user_id !== auth()->id()) {
			return response()->json(['error' => 'Доступ запрещён'], 403);
		}

		$request->validate([
			'status_id' => 'required|exists:task_statuses,id'
		]);

		$task->update(['status_id' => $request->status_id]);
		return response()->json($task);
	}

	public function destroy(Project $project, Task $task)
	{
		$this->authorizeProject($project);
		if ($task->project_id !== $project->id) abort(403);

		$task->delete();
		return redirect()->route('projects.show', $project)
			->with('success', 'Задача удалена');
	}

	public function restore(Project $project, Task $task)
	{
		$this->authorizeProject($project);
		if ($task->project_id !== $project->id) {
			abort(403);
		}

		$task->restore();
		return redirect()->route('projects.show', $project)
			->with('success', 'Задача восстановлена');
	}

    private function authorizeProject(Project $project)
    {
        if ($project->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
