<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Post $post)
    {   //validacion de comentarios
        $validaed = $request->validate([
            'contenido' => 'required|string|min:5',
            'autor' => 'required|string|max:255',
        ]);
        //creacion de comentarios asociados a un post
        $post->comments()->create($validaed);
        //redireccion a la vista del post con un mensaje de exito
        return redirect()->route('posts.show', $post)->with('success', 'Comentario agregado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
