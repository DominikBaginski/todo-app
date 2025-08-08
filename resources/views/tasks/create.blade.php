<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dodaj zadanie</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow sm:rounded-lg">
            <form method="POST" action="{{ route('tasks.store') }}" class="space-y-4">
                @csrf
                <div>
                    <x-input-label for="name">Nazwa</x-input-label>
                    <x-text-input id="name" name="name" type="text" class="w-full" required />
                    <x-input-error :messages="$errors->get('name')" />
                </div>
                <div>
                    <x-input-label for="description">Opis</x-input-label>
                    <textarea id="description" name="description" class="w-full border rounded p-2" rows="4"></textarea>
                    <x-input-error :messages="$errors->get('description')" />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <x-input-label for="priority">Priorytet</x-input-label>
                        <select id="priority" name="priority" class="w-full border rounded p-2" required>
                            @foreach(['low','medium','high'] as $p)
                                <option value="{{ $p }}">{{ $p }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('priority')" />
                    </div>
                    <div>
                        <x-input-label for="status">Status</x-input-label>
                        <select id="status" name="status" class="w-full border rounded p-2" required>
                            @foreach(['to-do','in progress','done'] as $s)
                                <option value="{{ $s }}">{{ $s }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('status')" />
                    </div>
                    <div>
                        <x-input-label for="due_date">Termin</x-input-label>
                        <x-text-input id="due_date" name="due_date" type="date" class="w-full" required />
                        <x-input-error :messages="$errors->get('due_date')" />
                    </div>
                </div>
                <div>
                    <x-primary-button>Zapisz</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>


