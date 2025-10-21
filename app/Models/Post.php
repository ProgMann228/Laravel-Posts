<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'title',
        'content',
        'category_id',
        'published_at',
    ];

    //связь "Post принадлежит Category
    public function category(){
        return $this->belongsTo(Category::class);
    }

}
