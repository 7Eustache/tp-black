# Plateforme Inscription Formations - TODO

## Étape 1: [IN PROGRESS] Installer dépendances (Breeze + Sanctum)
✅ `composer require laravel/breeze --dev` (ongoing)
- `php artisan breeze:install blade` (run after composer)
- `php artisan install:api` (Sanctum, ongoing)
- `npm install && npm run build`
✅ Ajouter role migration à users (created)

## Étape 2: [COMPLETED] Mettre à jour migrations
✅ formations: titre, description, duree
✅ niveaux: niveau  
✅ inscriptions: user_id, formation_id, niveau_id, telephone
✅ users: role enum (migration created)

## Étape 3: [COMPLETED] Créer Models + Relations
✅ Formation, Niveau, Inscription
✅ Update User (relations + casts role)

## Étape 4: [COMPLETED] Créer Controllers
✅ Admin: FormationController, InscriptionController
✅ User: DashboardController
✅ API: FormationController, NiveauController, InscriptionController

## Étape 5: [COMPLETED] Routes (web + api)
✅ web.php: dashboards (/dashboard user, /admin) + admin middleware
✅ api.php: REST endpoints (protected Sanctum)

## Étape 6: [COMPLETED] Vues Blade + Tailwind UI
✅ Layouts/app.blade.php
✅ User dashboard + inscription form
✅ Admin dashboard
✅ Admin CRUD forms (formations CRUD, inscriptions index/show)


## Étape 7: [COMPLETED] Seeders
✅ Seed formations, niveaux, users (admin/user)

## Étape 8: [PENDING] Migrate, Seed, Serve
- `php artisan migrate:fresh --seed`
- `php artisan serve`

**Prochain: Étape 1**

