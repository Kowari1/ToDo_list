<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskStatus;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Support\Messages;

class TaskController extends Controller
{
	public function index(Project $project)
	{
		$this->authorizeProject($project);

		$filter = request('filter', 'all');
		$tasks = $this->getFilteredTasks($project, $filter)->get();
		$statuses = TaskStatus::all();

		return view('projects.show', compact('project', 'tasks', 'statuses', 'filter'));
	}

	public function store(StoreTaskRequest $request, Project $project)
	{
		$this->authorizeProject($project);

		$project->tasks()->create($request->validated() + [
			'user_id' => auth()->id(),
		]);

		return redirect()->route('projects.show', $project)
			->with('success', 'Задача добавлена');
	}

	public function update(UpdateTaskRequest $request, Project $project, Task $task)
	{
		$this->authorizeProject($project);
		if ($task->project_id !== $project->id) {
			abort(403);
		}

		$task->update($request->validated());

		return redirect()->route('projects.show', $project)
			->with('success', Messages::TASK_UPDATED);
	}

	public function updateStatus(Request $request, Task $task)
	{
		$user = auth()->user();

		if ($task->user_id !== $user->id) {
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
			->with('success', Messages::TASK_DELETED);
	}

	public function restore(Project $project, Task $task)
	{
		$this->authorizeProject($project);
		if ($task->project_id !== $project->id) {
			abort(403);
		}

		$task->restore();
		return redirect()->route('projects.show', $project)
			->with('success', Messages::TASK_RESTORED);
	}

	private function authorizeProject(Project $project)
	{
		$user = auth()->user();

		if ($project->user_id !== $user->id && !$user->is_admin) {
			abort(403);
		}
	}

	private function getFilteredTasks(Project $project, string $filter = 'all')
	{
		$query = $project->tasks()->with('status');

		$completedId = TaskStatus::completedId();

		return match ($filter) {
			'active' => $query->where('status_id', '!=', $completedId),
			'completed' => $query->where('status_id', $completedId),
			'trashed' => $query->onlyTrashed(),
			default => $query->whereNull('deleted_at'),
		};
	}
}
