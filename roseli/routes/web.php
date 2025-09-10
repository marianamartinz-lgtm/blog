<?php
// routes/web.php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Rota para listar posts
Route::get('/posts', function () {
    // Se não existir ainda, cria os posts iniciais
    if (!session()->has('posts')) {
        session(['posts' => [
            ['id' => 1, 'title' => 'Primeiro Post', 'content' => 'Conteúdo do meu primeiro post.'],
            ['id' => 2, 'title' => 'Aprendendo Laravel', 'content' => 'Laravel é um framework incrível para PHP.'],
        ]]);
    }

    $posts = session('posts');
    return view('posts', ['posts' => $posts]);
});

// Tela de criação
Route::get('/posts/create', function () {
    return view('create-post');
});

// Salvar novo post
Route::post('/posts', function (Request $request) {
    $posts = session('posts');
    $newPost = [
        'id' => count($posts) + 1,
        'title' => $request->title,
        'content' => $request->content,
    ];
    $posts[] = $newPost;

    // Atualiza sessão
    session(['posts' => $posts]);

    return redirect('/posts');
});

