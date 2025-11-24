<x-guest-layout>
    <div class="text-center py-6">
        <h2 class="text-xl font-semibold text-white-800 mb-2">
            Ваш аккаунт заблокирован
        </h2>
        <p class="text-gray-600 mb-4">
            Обратитесь к администратору.
        </p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded">
                Выйти
            </button>
        </form>
    </div>
</x-guest-layout>
