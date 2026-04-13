<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tableau de bord Admin</h2>
            <a href="{{ route('admin.formations.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-md transition">+ Nouvelle Formation</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Stats -->
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <h2 class="text-xl font-semibold mb-4">Statistiques</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600">{{ $formations->count() }}</div>
                            <div class="text-sm text-gray-500">Formations</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-green-600">{{ $inscriptions->count() }}</div>
                            <div class="text-sm text-gray-500">Inscriptions</div>
                        </div>
                    </div>
                </div>

                <!-- Actions Rapides -->
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <h2 class="text-xl font-semibold mb-4">Actions Rapides</h2>
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('admin.formations.index') }}" class="block p-3 bg-blue-50 border border-blue-200 rounded-md text-center hover:bg-blue-100">Formations</a>
                        <a href="{{ route('admin.inscriptions.index') }}" class="block p-3 bg-indigo-50 border border-indigo-200 rounded-md text-center hover:bg-indigo-100">Inscriptions</a>
                    </div>
                </div>
            </div>

            <!-- Inscriptions Récentes -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-2xl font-semibold">Inscriptions Récentes</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Formation</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Utilisateur</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Niveau</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Téléphone</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($inscriptions as $inscription)
                                <tr>
                                    <td class="px-6 py-4">{{ $inscription->formation->titre }}</td>
                                    <td class="px-6 py-4">{{ $inscription->user->name }}</td>
                                    <td class="px-6 py-4">{{ $inscription->niveau->niveau }}</td>
                                    <td class="px-6 py-4">{{ $inscription->telephone }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $inscription->created_at->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">Aucune inscription</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>