<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Formation;
use App\Models\Niveau;
use App\Models\Inscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $formations = Formation::with('inscriptions')->get();
        $niveaux = Niveau::all();
        $inscriptions = Auth::user()->inscriptions()->with(['formation', 'niveau'])->latest()->get();

        return view('user.dashboard', compact('formations', 'niveaux', 'inscriptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'telephone' => 'required|string|min:10',
        ]);

        Inscription::create([
            'user_id' => Auth::id(),
            'formation_id' => $request->formation_id,
            'niveau_id' => $request->niveau_id,
            'telephone' => $request->telephone,
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Inscription réussie !');
    }
}

