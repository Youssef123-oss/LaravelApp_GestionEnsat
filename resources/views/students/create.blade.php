<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Add Student</h2></x-slot>

    <div class="p-6">
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100">
                <ul>
                    @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>N Appoge</label>
                <input class="border p-2 w-full" name="n_appoge" value="{{ old('n_appoge') }}" />
            </div>

            <div class="mb-3">
                <label>Nom</label>
                <input class="border p-2 w-full" name="nom" value="{{ old('nom') }}" />
            </div>

            <div class="mb-3">
                <label>Prenom</label>
                <input class="border p-2 w-full" name="prenom" value="{{ old('prenom') }}" />
            </div>

            <div class="mb-3">
                <label>Telephone</label>
                <input class="border p-2 w-full" name="telephone" value="{{ old('telephone') }}" />
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input class="border p-2 w-full" name="email" value="{{ old('email') }}" />
            </div>

            <div class="mb-3">
                <label>Photo</label>
                <input type="file" name="photo" />
            </div>

            <button class="border px-4 py-2" type="submit">Save</button>
        </form>
    </div>
</x-app-layout>
