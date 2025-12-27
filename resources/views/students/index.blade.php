<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Students
        </h2>
    </x-slot>

    <div class="p-6">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100">{{ session('success') }}</div>
        @endif

        <a class="underline" href="{{ route('students.create') }}">+ Add Student</a>

        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full border">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border p-2">Photo</th>
                        <th class="border p-2">N Appoge</th>
                        <th class="border p-2">Nom</th>
                        <th class="border p-2">Prenom</th>
                        <th class="border p-2">Email</th>
                        <th class="border p-2">Telephone</th>
                        <th class="border p-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $s)
                        <tr>
                            <td class="border p-2">
                                @if($s->photo_path)
                                    <img src="{{ asset('storage/'.$s->photo_path) }}" class="h-10 w-10 object-cover rounded" />
                                @endif
                            </td>
                            <td class="border p-2">{{ $s->n_appoge }}</td>
                            <td class="border p-2">{{ $s->nom }}</td>
                            <td class="border p-2">{{ $s->prenom }}</td>
                            <td class="border p-2">{{ $s->telephone }}</td>
                            <td class="border p-2">
                                <a class="underline" href="{{ route('students.show', $s) }}">View</a>
                                |
                                <a class="underline" href="{{ route('students.edit', $s) }}">Edit</a>
                                |
                                <form class="inline" method="POST" action="{{ route('students.destroy', $s) }}"
                                      onsubmit="return confirm('Delete student?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="underline text-red-600" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4">
                {{ $students->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
