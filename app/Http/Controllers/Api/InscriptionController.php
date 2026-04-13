<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Inscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InscriptionController extends Controller
{
    public function index()
    {
        return Auth::user()->inscriptions()->with(['formation', 'niveau'])->latest()->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'telephone' => 'required|string|min:10',
        ]);

        $inscription = Inscription::create([
            'user_id' => Auth::id(),
            'formation_id' => $request->formation_id,
            'niveau_id' => $request->niveau_id,
            'telephone' => $request->telephone,
        ]);

        return $inscription->load('formation', 'niveau');
    }
}

