<?php

namespace Database\Seeders;

use App\Models\Formation;
use App\Models\Niveau;
use App\Models\User;
use Illuminate\Database\Seeder;

class FormationSeeder extends Seeder
{
    public function run(): void
    {
        // Niveaux
        Niveau::create(['niveau' => 'Débutant']);
        Niveau::create(['niveau' => 'Intermédiaire']);
        Niveau::create(['niveau' => 'Avancé']);

        // Users
        $user = User::create([
            'name' => 'Utilisateur',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Formations
        Formation::create([
            'titre' => 'Laravel Avancé',
            'description' => 'Formation complète sur Laravel 12, API, authentification, etc.',
            'duree' => 24,
        ]);
        Formation::create([
            'titre' => 'Vue.js 3',
            'description' => 'Maîtrisez Vue.js 3, Composition API, Pinia, Vue Router.',
            'duree' => 16,
        ]);
        Formation::create([
            'titre' => 'Tailwind CSS Pro',
            'description' => 'Design moderne avec Tailwind CSS v4, composants, dark mode.',
            'duree' => 12,
        ]);
    }
}

