<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //return "Esto es el método index"; 
        $post = Post::orderBy('id', 'desc')->paginate(5);
        return view('posts.index', ['posts' => $post]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(self::rules());
        Post::create($request->all());
        return redirect()->route('posts.index')->with('mensaje', 'Post guardado');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $request->validate(self::rules($post->id));
        $post->update($request->all());
        return redirect()->route('posts.index')->with('mensaje', 'Post editado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('mensaje', 'Post borrado');
    }

    private static function rules(?int $id = null): array
    {
        return [
            'titulo' => ['required', 'string', 'min:3', 'max:100', 'unique:posts,titulo,' . $id],
            'contenido' => ['required', 'string', 'min:15', 'max:250'],
            'estado' => ['required', 'in:Publicado,Borrador'],
            'imagen' => ['nullable', 'image', 'max:2048']
        ];
    }
}
