@extends('layouts.app')

@section('title', $formation->titre)

@section('content')
<div class="max-w-4xl">
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-bold">{{ $formation->titre }}</h1>
            <p class="text-2xl text-gray-600 mt-2">{{ $formation->duree }} heures</p>
        </div>
        <div class="space-x-2">
            <a href="{{ route('admin.formations.edit', $formation) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">Modifier</a>
            <form action="{{ route('admin.formations.destroy', $formation) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Confirmer ?')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md">Supprimer</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white p-8 rounded-lg shadow-lg">
            <h2 class="text-xl font-semibold mb-4">Description</h2>
            <p class="text-lg leading-relaxed whitespace-pre-wrap">{{ $formation->description }}</p>
        </div>
        
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <h3 class="text-lg font-semibold mb-3">Statistiques</h3>
                <div class="grid grid-cols-2 gap-4 text-center">
                    <div>
                        <div class="text-2xl font-bold text-green-600">{{ $formation->inscriptions_count }}</div>
                        <div class="text-sm text-gray-500">Inscriptions</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-blue-600">{{ $formation->created_at->format('d/m/Y') }}</div>
                        <div class="text-sm text-gray-500">Créée le</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($formation->inscriptions->isNotEmpty())
        <div class="mt-12">
            <h2 class="text-2xl font-bold mb-6">Inscriptions ({{ $formation->inscriptions_count }})</h2>
            <div class="overflow-x-auto">
                <table class="w-full bg-white shadow-lg rounded-lg">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Utilisateur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Niveau</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tel</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($formation->inscriptions as $inscription)
                            <tr>
                                <td class="px-6 py-4">{{ $inscription->user->name }}</td>
                                <td class="px-6 py-4">{{ $inscription->niveau->niveau }}</td>
                                <td class="px-6 py-4">{{ $inscription->telephone }}</td>
                                <td class="px-6 py-4 text-sm">{{ $inscription->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection

