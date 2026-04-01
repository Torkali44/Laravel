<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    private $posts = [
        ["id" => 1, "title" => "Post 1", "body" => "body post"],
        ["id" => 2, "title" => "Post 2", "body" => "body post"],
        ["id" => 3, "title" => "Post 3", "body" => "body post"],
    ];

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view("posts.index", ['posts' => $this->posts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("posts.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $newId = count($this->posts) > 0 ? max(array_column($this->posts, 'id')) + 1 : 1;
        
        $this->posts[] = [
            "id" => $newId,
            "title" => $request->input('title'),
            "body" => $request->input('body'),
        ];

        return view('posts.index', ['posts' => $this->posts]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $posts = collect($this->posts);
        $post = $posts->firstWhere('id', $id);
        if ($post) {
            return view('posts.show', ['post' => $post]);
        }
        if (!$post) {
            abort(404);
        }
        
        return view('posts.show', ['post' => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $posts = collect($this->posts);
        $post = $posts->firstWhere('id', $id);

        if (!$post) {
            abort(404);
        }
        
        return view('posts.update', ['post' => $post]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        foreach ($this->posts as &$post) {
            if ($post['id'] == $id) {
                $post['title'] = $request->input('title');
                $post['body'] = $request->input('body');
                break;
            }
        }

        return view('posts.show', ['post' => $post]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->posts = array_filter($this->posts, function($post) use ($id) {
            return $post['id'] != $id;
        });

        $this->posts = array_values($this->posts);

        return view('posts.index', ['posts' => $this->posts]);
    }
}
