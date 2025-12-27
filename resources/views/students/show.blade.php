<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Student Details</h2></x-slot>

    <div class="p-6">
        <a class="underline" href="{{ route('students.index') }}">← Back</a>

        <div class="mt-4 border p-4">
            @if($student->photo_path)
                <img src="{{ asset('storage/'.$student->photo_path) }}" class="h-24 w-24 object-cover rounded mb-3" />
            @endif
            <p><b>N Appoge:</b> {{ $student->n_appoge }}</p>
            <p><b>Nom:</b> {{ $student->nom }}</p>
            <p><b>Prenom:</b> {{ $student->prenom }}</p>
            <p><b>Email:</b> {{ $student->email }}</p>
            <p><b>Telephone:</b> {{ $student->telephone }}</p>
        </div>
    </div>
</x-app-layout>
