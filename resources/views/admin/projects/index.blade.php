<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Админка — Все проекты</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-600">&larr; Назад к пользователям</a>

            @if($projects->isEmpty())
                <p class="text-gray-500 mt-4">Проектов нет.</p>
            @else
                <table class="min-w-full mt-4">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2 text-sm font-medium text-gray-500">ID</th>
                            <th class="text-left py-2 text-sm font-medium text-gray-500">Название</th>
                            <th class="text-left py-2 text-sm font-medium text-gray-500">Владелец</th>
                            <th class="text-left py-2 text-sm font-medium text-gray-500">Задач</th>
                            <th class="text-left py-2 text-sm font-medium text-gray-500">Дата</th>
                            <th class="text-left py-2 text-sm font-medium text-gray-500">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($projects as $project)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2 text-sm">{{ $project->id }}</td>
                                <td class="py-2 text-sm">
                                    <a href="{{ route('projects.show', $project) }}" class="text-blue-600 hover:underline">
                                        {{ $project->name }}
                                    </a>
                                </td>
                                <td class="py-2 text-sm">
                                    {{ $project->user?->name ?? '—' }}
                                </td>
                                <td class="py-2 text-sm">
                                    {{ $project->tasks_count }}
                                </td>
                                <td class="py-2 text-sm">
                                    {{ $project->created_at->format('d.m.Y') }}
                                </td>
                                <td class="py-2 text-sm">
                                    <form method="POST" action="{{ route('projects.destroy', $project) }}" class="inline" onsubmit="return confirm('Удалить проект и все задачи?')">
                                        @csrf
                                        @method('DELETE')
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
