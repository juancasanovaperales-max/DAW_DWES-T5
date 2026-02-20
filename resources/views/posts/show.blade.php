@extends('layout')

@section('title', $post->titulo)

@section('content')
    <h1>{{ $post->titulo }}</h1>
    <p>{{ $post->contenido }}</p>
    
    <h2>Comentarios</h2>
    <ul>
        @foreach ($post->comments as $comment)
            <li>
            <strong>{{ $comment->autor }}</strong>dijo:
            <p>{{ $comment->contenido }}</p> 
            <small>Publicado el{{ $comment->created_at->format('d/M/Y H:i') }}</small>
           </li>
        @endforeach
    </ul>

    <h3>Agregar un comentario</h3>
    @if (session('success'))
        <p class="success">
            {{ session('success') }}
        </p>
        @endif
    <form action="{{ route('comments.store', $post) }}" method="POST">
        @csrf
        <label for="autor">Nombre:</label>
        <input type="text" id="autor" name="autor" required>
        <label for="contenido">Comentario:</label>
        <textarea id="contenido" name="contenido" required></textarea>
        <button type="submit">añadir comentario</button>
    </form>
<a href="{{ route('posts.index') }}">Volver a la lista de posts</a>
@endsection