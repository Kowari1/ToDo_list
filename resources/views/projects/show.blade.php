<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ $project->name }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('projects.index') }}" class="text-sm text-gray-600">&larr; Все проекты</a>
                <a href="{{ route('projects.edit', $project) }}" class="ml-4 text-blue-600 hover:underline">Редактировать</a>
                <form method="POST" action="{{ route('projects.destroy', $project) }}" class="inline ml-4" onsubmit="return confirm('Удалить проект и все задачи?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline">Удалить</button>
                </form>
            </div>

            @if($project->description)
                <div class="mb-4 p-3 bg-gray-50 rounded">
                    <p>{{ $project->description }}</p>
                </div>
            @endif

            <!-- Вкладки -->
            <div class="mb-4">
                <a href="{{ route('projects.tasks.index', $project) }}?filter=all" class="mr-3 {{ $filter === 'all' ? 'font-bold' : '' }}">Все</a>
                <a href="{{ route('projects.tasks.index', $project) }}?filter=active" class="mr-3 {{ $filter === 'active' ? 'font-bold' : '' }}">Активные</a>
                <a href="{{ route('projects.tasks.index', $project) }}?filter=completed" class="mr-3 {{ $filter === 'completed' ? 'font-bold' : '' }}">Выполнено</a>
                <a href="{{ route('projects.tasks.index', $project) }}?filter=trashed" class="mr-3 {{ $filter === 'trashed' ? 'font-bold' : '' }}">Удалённые</a>
            </div>

            <!-- Форма быстрого добавления -->
            <form method="POST" action="{{ route('projects.tasks.store', $project) }}" class="mb-6 flex flex-wrap gap-2">
                @csrf
                <input type="text" name="title" placeholder="Новая задача" required
                       class="border rounded px-2 py-1 flex-grow min-w-[200px]">
                <select name="status_id" class="border rounded px-2 py-1">
                    @foreach($statuses as $status)
                        <option value="{{ $status->id }}" @if($status->name === 'в ожидании') selected @endif>
                            {{ $status->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="bg-blue-600 text-black px-3 py-1 rounded">+</button>
            </form>

            <!-- Список задач -->
            @if($tasks->isEmpty())
                <p class="text-gray-500">Задач нет.</p>
            @else
                <ul class="space-y-2">
                    @foreach($tasks as $task)
                        <li class="flex items-center justify-between p-3 bg-white border rounded">
                            <div>
                                <span>{{ $task->title }}</span>
                                @if($task->description)
                                    <p class="text-sm text-gray-500 mt-1">{{ Str::limit($task->description, 50) }}</p>
                                @endif
                            </div>
                            <div class="flex items-center gap-2">
                                <select onchange="updateStatus({{ $task->id }}, this.value)" class="text-sm border rounded px-1">
                                    @foreach($statuses as $status)
                                        <option value="{{ $status->id }}" {{ $task->status_id == $status->id ? 'selected' : '' }}>
                                            {{ $status->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if($task->trashed())
                                    <form method="POST" action="{{ route('projects.tasks.restore', [$project, $task->id]) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-green-600 text-lg" title="Восстановить">✓</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('projects.tasks.destroy', [$project, $task->id]) }}" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 text-lg" title="Удалить">×</button>
                                    </form>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
    function updateStatus(taskId, statusId) {
        fetch(`/api/tasks/${taskId}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ status_id: statusId })
        }).catch(() => location.reload());
    }
    </script>
    @endpush
</x-app-layout>
