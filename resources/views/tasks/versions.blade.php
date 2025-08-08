<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Historia zmian: {{ $task->name }}</h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-4 shadow sm:rounded-lg">
            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th>Wersja</th>
                        <th>Nazwa</th>
                        <th>Priorytet</th>
                        <th>Status</th>
                        <th>Termin</th>
                        <th>Zmodyfikowano</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($versions as $v)
                        <tr class="border-t">
                            <td>{{ $v->version_number }}</td>
                            <td>{{ $v->name }}</td>
                            <td>{{ $v->priority }}</td>
                            <td>{{ $v->status }}</td>
                            <td>{{ $v->due_date->format('Y-m-d') }}</td>
                            <td>{{ $v->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>


