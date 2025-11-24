<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Редактировать проект</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('projects.show', $project) }}" class="text-sm text-gray-600 mb-4 inline-block">&larr; Назад</a>

            <form method="POST" action="{{ route('projects.update', $project) }}" class="max-w-md">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Название *</label>
                    <input type="text" name="name" id="name" required
                           value="{{ old('name', $project->name) }}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium text-gray-700">Описание</label>
                    <textarea name="description" id="description" rows="3"
                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $project->description) }}</textarea>
                    @error('description')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Сохранить
                    </button>
                    <a href="{{ route('projects.show', $project) }}" class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-50">
                        Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
