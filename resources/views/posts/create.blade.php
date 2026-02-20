@extends('layout')

@section('title', 'Crear Post')


@section('content')

<h1>Crear nuevo Post</h1>
<form action="{{ route('posts.store') }}" method="POST">
    @csrf
    <label for="titulo">Título:</label>
    <input type="text" id="titulo" name="titulo" required>
    <label for="contenido">Contenido:</label>
    <textarea id="contenido" name="contenido" required></textarea>
    <button type="submit">Guardar</button>
</form>

@endsection