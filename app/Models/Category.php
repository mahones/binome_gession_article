<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Category as myCategory;

class Category extends Model
{
    use HasFactory;

    protected $fillable =[
        'name',
        'slug',
        'description',
        'parent_id',
        'user_id',
    ];

    protected $hidden =[
        'parent_id',
        'user_id',
    ];

    public function parent()
    {
        return $this->belongsTo(myCategory::class);
    }
    public function children()
    {
        return $this->hasMany(myCategory::class, 'parent_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function articles()
    {
        return $this->belongsToMany(Article::class, 'article_category', 'category_id', 'article_id');
    }
}
