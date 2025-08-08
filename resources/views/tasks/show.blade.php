<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Podgląd zadania</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow sm:rounded-lg space-y-2">
            <div class="text-2xl font-semibold">{{ $task->name }}</div>
            <div><span class="font-semibold">Priorytet:</span> {{ $task->priority }}</div>
            <div><span class="font-semibold">Status:</span> {{ $task->status }}</div>
            <div><span class="font-semibold">Termin:</span> {{ $task->due_date->format('Y-m-d') }}</div>
            <div class="mt-2">{{ $task->description }}</div>

            <div class="mt-4 flex gap-3">
                <a href="{{ route('tasks.edit', $task) }}" class="text-blue-600">Edytuj</a>
                <a href="{{ route('tasks.versions', $task) }}" class="text-blue-600">Historia zmian</a>
                <a href="{{ route('tasks.shares', $task) }}" class="text-blue-600">Udostępnienia</a>
                <form method="POST" action="{{ $task->google_event_id ? route('tasks.google.detach', $task) : route('tasks.google.attach', $task) }}">
                    @csrf
                    <button class="text-green-700">{{ $task->google_event_id ? 'Odłącz z Google Calendar' : 'Dodaj do Google Calendar' }}</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>


