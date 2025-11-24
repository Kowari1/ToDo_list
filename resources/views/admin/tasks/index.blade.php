<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Админка — Все задачи</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-600">&larr; Назад к пользователям</a>

            @if($tasks->isEmpty())
                <p class="text-gray-500 mt-4">Задач нет.</p>
            @else
                <table class="min-w-full mt-4">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2 text-sm font-medium text-gray-500">ID</th>
                            <th class="text-left py-2 text-sm font-medium text-gray-500">Задача</th>
                            <th class="text-left py-2 text-sm font-medium text-gray-500">Проект</th>
                            <th class="text-left py-2 text-sm font-medium text-gray-500">Владелец</th>
                            <th class="text-left py-2 text-sm font-medium text-gray-500">Статус</th>
                            <th class="text-left py-2 text-sm font-medium text-gray-500">Дата</th>
                            <th class="text-left py-2 text-sm font-medium text-gray-500">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tasks as $task)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2 text-sm">{{ $task->id }}</td>
                                <td class="py-2 text-sm">
                                    <a href="{{ route('projects.show', $task->project) }}" class="text-blue-600 hover:underline">
                                        {{ $task->title }}
                                    </a>
                                </td>
                                <td class="py-2 text-sm">
                                    {{ $task->project->name ?? '—' }}
                                </td>
                                <td class="py-2 text-sm">
                                    {{ $task->user->name ?? '—' }}
                                </td>
                                <td class="py-2 text-sm">
                                    <span class="px-2 py-0.5 rounded text-xs
                                        @if($task->status->name === 'выполнено') bg-green-100 text-green-800
                                        @elseif($task->status->name === 'в работе') bg-yellow-100 text-yellow-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ $task->status->name }}
                                    </span>
                                </td>
                                <td class="py-2 text-sm">
                                    {{ $task->created_at->format('d.m.Y') }}
                                </td>
                                <td class="py-2 text-sm">
                                    <form method="POST" action="{{ route('projects.tasks.destroy', [$task->project_id, $task->id]) }}" class="inline" onsubmit="return confirm('Удалить задачу?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</x-app-layout>
