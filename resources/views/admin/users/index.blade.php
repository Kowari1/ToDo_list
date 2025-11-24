<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Админка — Пользователи</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <table class="min-w-full">
                <thead>
                    <tr>
                        <th class="text-left py-2">Имя</th>
                        <th class="text-left py-2">Email</th>
                        <th class="text-left py-2">Статус</th>
                        <th class="text-left py-2">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr class="border-b">
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->is_blocked)
                                    <span class="text-red-600">Заблокирован</span>
                                @else
                                    <span class="text-green-600">Активен</span>
                                @endif
                            </td>
                            <td>
                                @unless($user->is_admin)
                                    <form method="POST" action="{{ route('admin.users.toggle-block', $user) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-blue-600">
                                            {{ $user->is_blocked ? 'Разблокировать' : 'Заблокировать' }}
                                        </button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
