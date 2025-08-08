<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Zadania</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-4 shadow sm:rounded-lg mb-4">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-3">
                <div>
                    <x-input-label for="priority">Priorytet</x-input-label>
                    <select name="priority[]" id="priority" multiple class="w-full border rounded p-2">
                        @foreach(['low','medium','high'] as $p)
                            <option value="{{ $p }}" @selected(collect(request('priority'))->contains($p))>{{ $p }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="status">Status</x-input-label>
                    <select name="status[]" id="status" multiple class="w-full border rounded p-2">
                        @foreach(['to-do','in progress','done'] as $s)
                            <option value="{{ $s }}" @selected(collect(request('status'))->contains($s))>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="due_from">Termin od</x-input-label>
                    <x-text-input type="date" name="due_from" id="due_from" :value="request('due_from')" class="w-full" />
                </div>
                <div>
                    <x-input-label for="due_to">Termin do</x-input-label>
                    <x-text-input type="date" name="due_to" id="due_to" :value="request('due_to')" class="w-full" />
                </div>
                <div class="flex items-end">
                    <x-primary-button>Filtruj</x-primary-button>
                </div>
            </form>
        </div>

        <div class="bg-white p-4 shadow sm:rounded-lg">
            <div class="flex justify-between mb-3">
                <div></div>
                <a href="{{ route('tasks.create') }}" class="text-blue-600">+ Dodaj zadanie</a>
            </div>
            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th>Nazwa</th>
                        <th>Priorytet</th>
                        <th>Status</th>
                        <th>Termin</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr class="border-t">
                            <td><a class="text-blue-600" href="{{ route('tasks.show', $task) }}">{{ $task->name }}</a></td>
                            <td>{{ $task->priority }}</td>
                            <td>{{ $task->status }}</td>
                            <td>{{ $task->due_date->format('Y-m-d') }}</td>
                            <td class="text-right">
                                <a href="{{ route('tasks.edit', $task) }}" class="text-blue-600 mr-2">Edytuj</a>
                                <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600" onclick="return confirm('Usunąć zadanie?')">Usuń</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center p-4">Brak zadań</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $tasks->links() }}</div>
        </div>
    </div>
</x-app-layout>


