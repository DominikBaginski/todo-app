<x-guest-layout>
    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow sm:rounded-lg space-y-2">
            <div class="text-2xl font-semibold">{{ $task->name }}</div>
            <div><span class="font-semibold">Priorytet:</span> {{ $task->priority }}</div>
            <div><span class="font-semibold">Status:</span> {{ $task->status }}</div>
            <div><span class="font-semibold">Termin:</span> {{ $task->due_date->format('Y-m-d') }}</div>
            <div class="mt-2">{{ $task->description }}</div>
        </div>
    </div>
</x-guest-layout>


