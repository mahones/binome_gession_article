<?php

namespace App\Actions\Articles;

use App\Models\Article;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UpdateAction
{
    /**
     * Met à jour un article, son image et ses catégories.
     *
     * @param  array<string, mixed>  $data  Données validées
     * @param  UploadedFile|null     $image Nouvelle image, ou null pour garder l'actuelle
     */
    public function execute(Article $article, array $data, ?UploadedFile $image = null): Article
    {
        // Slug vide : on garde l'ancien
        if (empty($data['slug'])) {
            unset($data['slug']);
        }

        // Nouvelle image : on supprime l'ancienne du disque, puis on stocke la nouvelle.
        // Pas de nouvelle image : on ne touche pas à la colonne.
        if ($image) {
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }
            $data['image'] = $image->store('articles', 'public');
        } else {
            unset($data['image']);
        }

        $categories = $data['categories'] ?? [];
        unset($data['categories']);

        return DB::transaction(function () use ($article, $data, $categories) {
            $article->update($data);
            $article->categories()->sync($categories);

            return $article;
        });
    }
}
