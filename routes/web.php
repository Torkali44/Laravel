<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get("/", function () {
    return view("welcome");
});
Route::get("posts", function(){
    $posts = session()->get('posts', [
        [
            "id"=>1,
            "title"=>"Post1",
            "body"=>"body post",
        ],
        [
            "id"=>2,
            "title"=>"Post2",
            "body"=>"body post",
        ]
    ]);

    return view("posts.index", compact('posts'));
})->name('posts.index');


Route::get('posts/{id}', function($id){
    $posts = session()->get('posts', []);

    foreach($posts as $post){
        if($post['id'] == $id){
            return view("posts.show", compact('post'));
        }
    }

    abort(404);
})->name('posts.show')->where('id', '[0-9]+');


Route::get('posts/create', function(){
    return view('posts.create');
})->name('posts.create');


Route::post('posts/store', function(Request $request){
    $posts = session()->get('posts', []);

    $posts[] = [
        "id" => count($posts) + 1,
        "title" => $request->title,
        "body" => $request->body,
    ];

    session()->put('posts', $posts);

    return redirect('posts');
})->name('posts.store');


Route::get('posts/edit/{id}', function($id){
    $posts = session()->get('posts', []);

    foreach($posts as $post){
        if($post['id'] == $id){
            return view('posts.update', compact('post'));
        }
    }

    abort(404);
})->name('posts.edit');


Route::post('posts/update/{id}', function(Request $request, $id){
    $posts = session()->get('posts', []);

    foreach($posts as $index => $post){
        if($post['id'] == $id){
            $posts[$index]['title'] = $request->title;
            $posts[$index]['body'] = $request->body;
        }
    }

    session()->put('posts', $posts);

    return redirect('posts');
})->name('posts.update');


Route::get('posts/delete/{id}', function($id){
    $posts = session()->get('posts', []);

    foreach($posts as $index => $post){
        if($post['id'] == $id){
            unset($posts[$index]);
        }
    }

    session()->put('posts', $posts);

    return redirect('posts');
})->name('posts.delete');