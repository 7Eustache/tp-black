<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Bienvenue, {{ Auth::user()->name }} !
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Mes Inscriptions -->
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <h2 class="text-2xl font-semibold mb-4">Mes Inscriptions</h2>
                    @if($inscriptions->isEmpty())
                        <p class="text-gray-500">Aucune inscription pour le moment.</p>
                    @else
                        <div class="space-y-3">
                            @foreach($inscriptions as $inscription)
                                <div class="border border-gray-200 rounded-md p-4">
                                    <h3 class="font-bold">{{ $inscription->formation->titre }}</h3>
                                    <p class="text-gray-600">Niveau: {{ $inscription->niveau->niveau }}</p>
                                    <p class="text-gray-600">Téléphone: {{ $inscription->telephone }}</p>
                                    <p class="text-sm text-gray-500">Inscrit le {{ $inscription->created_at->format('d/m/Y') }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Formulaire d'inscription -->
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <h2 class="text-2xl font-semibold mb-6">S'inscrire à une formation</h2>
                    <form method="POST" action="{{ route('user.dashboard.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium mb-2">Formation</label>
                            <select name="formation_id" required class="w-full p-3 border border-gray-300 rounded-md bg-white focus:ring-2 focus:ring-blue-500">
                                <option value="">Choisir une formation</option>
                                @foreach($formations as $formation)
                                    <option value="{{ $formation->id }}">{{ $formation->titre }} ({{ $formation->duree }}h)</option>
                                @endforeach
                            </select>
                            @error('formation_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Niveau</label>
                            <select name="niveau_id" required class="w-full p-3 border border-gray-300 rounded-md bg-white focus:ring-2 focus:ring-blue-500">
                                <option value="">Choisir un niveau</option>
                                @foreach($niveaux as $niveau)
                                    <option value="{{ $niveau->id }}">{{ $niveau->niveau }}</option>
                                @endforeach
                            </select>
                            @error('niveau_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Téléphone</label>
                            <input type="tel" name="telephone" required class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500" placeholder="+229 XX XX XX XX">
                            @error('telephone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-md transition duration-200">
                            S'inscrire
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>