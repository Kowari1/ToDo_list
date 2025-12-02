<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Мои проекты</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('projects.create') }}" class="text-blue-600 hover:underline">
                    + Новый проект
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 text-sm text-green-600">{{ session('success') }}</div>
            @endif

            @if($projects->isEmpty())
                <p class="text-gray-500">У вас нет проектов.</p>
            @else
                <ul>
                    @foreach($projects as $project)
                        <li class="py-2 border-b">
                            <a href="{{ route('projects.show', $project) }}" class="text-blue-600 hover:underline">
                                {{ $project->name }}
                            </a>
                            @if($project->description)
                                <p class="text-sm text-gray-500 mt-1">{{ Str::limit($project->description, 60) }}</p>
                            @endif
                            <span class="text-sm text-gray-400 ml-2">
                                {{ $project->tasks_count }} задач
                            </span>
                        </li>
                    @endforeach
                </ul>
			 <div class="mt-6">
        			{{ $projects->links() }}
    			</div>
            @endif
        </div>
    </div>
</x-app-layout>
