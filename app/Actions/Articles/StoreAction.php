<?php

namespace App\Actions\Articles;

use App\Models\Article;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StoreAction
{
    /**
     * Crée un article avec son image et ses catégories.
     *
     * @param  array<string, mixed>  $data   Données validées (title, slug, body, is_published, categories...)
     * @param  int                   $userId Auteur de l'article
     * @param  UploadedFile|null     $image  Image envoyée par le formulaire, s'il y en a une
     */
    public function execute(array $data, int $userId, ?UploadedFile $image = null): Article
    {
        $data['user_id'] = $userId;
        $data['slug'] = $data['slug'] ?? $this->uniqueSlug($data['title']);

        // Image : stockée dans storage/app/public/articles, on garde seulement le chemin
        if ($image) {
            $data['image'] = $image->store('articles', 'public');
        }

        // Les catégories vont dans la table pivot, pas dans la table articles
        $categories = $data['categories'] ?? [];
        unset($data['categories']);

        return DB::transaction(function () use ($data, $categories) {
            $article = Article::create($data);
            $article->categories()->sync($categories);

            return $article;
        });
    }

    /**
     * Génère un slug à partir du titre, en ajoutant -2, -3... s'il existe déjà.
     */
    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'article';
        $slug = $base;
        $i = 2;
        while (Article::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
