<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Services\ProductService;

class PostController extends Controller
{
    protected $service;

    public function __construct(ProductService $service){
        $this->service = $service;
    }

    public function index(){
        $posts = $this->service->index();

        return response()->json($posts);
    }
    public function show($id){
        $post = $this->service->show($id);

        return response()->json($post);
    }
    public function store(StorePostRequest $request){
        $post = $this->service->store($request);

        return response()->json([
            'message' => 'Post created',
            'post' => $post
        ]);
    }
    public function search(Request $request){
        $title = $request->query('title');
        $posts = $this->service->find($title);

        return response()->json($posts);
    }
}
