<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Edit Student</h2></x-slot>

    <div class="p-6">
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100">
                <ul>
                    @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('students.update', $student) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>N Appoge</label>
                <input class="border p-2 w-full" name="n_appoge" value="{{ old('n_appoge', $student->n_appoge) }}" />
            </div>

            <div class="mb-3">
                <label>Nom</label>
                <input class="border p-2 w-full" name="nom" value="{{ old('nom', $student->nom) }}" />
            </div>

            <div class="mb-3">
                <label>Prenom</label>
                <input class="border p-2 w-full" name="prenom" value="{{ old('prenom', $student->prenom) }}" />
            </div>

            <div class="mb-3">
                <label>Telephone</label>
                <input class="border p-2 w-full" name="telephone" value="{{ old('telephone', $student->telephone) }}" />
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input class="border p-2 w-full" name="email" value="{{ old('email', $student->email) }}" />

            <div class="mb-3">
                <label>New Photo (optional)</label>
                <input type="file" name="photo" />
                @if($student->photo_path)
                    <div class="mt-2">
                        <img src="{{ asset('storage/'.$student->photo_path) }}" class="h-14 w-14 object-cover rounded" />
                    </div>
                @endif
            </div>

            <button class="border px-4 py-2" type="submit">Update</button>
        </form>
    </div>
</x-app-layout>
