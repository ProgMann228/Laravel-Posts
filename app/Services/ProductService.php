<?php

namespace App\Services;

use App\Http\Requests\StorePostRequest;
use App\Models\Post;

class ProductService
{
    public function index(){
        $posts = Post::with('category')->get();

        return $posts;
    }
    public function show($id){
        $post = Post::with('category')->findOrFail($id);

        return $post;
    }
    public function store(StorePostRequest $request){
        $val = $request->validated();
        $post = Post::create($val);

        return $post;
    }
    public function find($title){
        $post = Post::with('category')
        ->where('title', 'like',"%$title%")
        ->get();

        return $post;
    }

}
