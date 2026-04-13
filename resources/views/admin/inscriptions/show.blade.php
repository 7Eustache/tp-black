@extends('layouts.app')

@section('title', 'Détail Inscription')

@section('content')
<div class="max-w-2xl">
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-bold">Inscription #{{ $inscription->id }}</h1>
            <p class="text-xl text-gray-600">Formation: {{ $inscription->formation->titre }}</p>
        </div>
        <form action="{{ route('admin.inscriptions.destroy', $inscription) }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Confirmer suppression ?')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md">Supprimer</button>
        </form>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-lg space-y-6">
        <div>
            <h2 class="text-xl font-semibold mb-3">Utilisateur</h2>
            <p class="text-lg">{{ $inscription->user->name }}</p>
            <p class="text-sm text-gray-500">{{ $inscription->user->email }}</p>
        </div>
        <div>
            <h2 class="text-xl font-semibold mb-3">Formation</h2>
            <p class="text-lg font-medium">{{ $inscription->formation->titre }}</p>
            <p class="text-sm">{{ Str::limit($inscription->formation->description, 100) }}</p>
            <p class="text-sm font-medium">{{ $inscription->formation->duree }}h</p>
        </div>
        <div>
            <h2 class="text-xl font-semibold mb-3">Niveau</h2>
            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                {{ $inscription->niveau->niveau }}
            </span>
        </div>
        <div>
            <h2 class="text-xl font-semibold mb-3">Contact</h2>
            <p class="text-lg">{{ $inscription->telephone }}</p>
        </div>
        <div>
            <h2 class="text-xl font-semibold mb-3">Date</h2>
            <p class="text-lg">{{ $inscription->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>
</div>
@endsection

