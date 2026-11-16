<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Utilisateur de test (mot de passe : password)
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Catégories racines (affichées dans le pied de page) avec leurs sous-catégories
        $tree = [
            'Monde' => ['Économie', 'Religion', 'Conflits', 'Sports'],
            'Divertissement' => ['Célébrités', 'Films', 'Musique', 'Style de vie'],
            'Santé' => ['Recherche médicale', 'Vie saine', 'Santé mentale'],
            'Affaires' => ['Marchés', 'Technologie', 'Immobilier'],
        ];

        $all = collect();
        foreach ($tree as $rootName => $children) {
            $root = Category::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($rootName)],
                ['name' => $rootName, 'user_id' => $user->id, 'description' => "Actualités : {$rootName}"]
            );
            $all->push($root);

            foreach ($children as $childName) {
                $all->push(Category::firstOrCreate(
                    ['slug' => \Illuminate\Support\Str::slug($childName)],
                    ['name' => $childName, 'parent_id' => $root->id, 'user_id' => $user->id]
                ));
            }
        }

        // 20 articles, chacun avec 1 à 3 catégories
        Article::factory(20)
            ->create(['user_id' => $user->id])
            ->each(fn (Article $article) => $article->categories()->attach(
                $all->random(rand(1, 3))->pluck('id')
            ));
    }
}
