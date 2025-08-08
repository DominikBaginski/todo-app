<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Udostępnienia: {{ $task->name }}</h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-4 shadow sm:rounded-lg space-y-3">
            <form method="POST" action="{{ route('tasks.shares.store', $task) }}">
                @csrf
                <x-primary-button>Generuj link (7 dni)</x-primary-button>
            </form>

            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th>Link</th>
                        <th>Wygasa</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shares as $share)
                        <tr class="border-t">
                            <td>
                                <a class="text-blue-600" href="{{ route('tasks.public', $share->token) }}" target="_blank">
                                    {{ route('tasks.public', $share->token) }}
                                </a>
                            </td>
                            <td>{{ $share->expires_at->format('Y-m-d H:i') }}</td>
                            <td class="text-right">
                                <form method="POST" action="{{ route('tasks.shares.destroy', [$task, $share]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Usuń</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center p-4">Brak linków</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>


