@extends('layouts.app')
 
@section('title', $book['title'])
 
@section('content')
    <a href="/books" class="back-link">← Volver a Libros</a>
    <div class="detail">
        <h1>{{ $book['title'] }}</h1>
        <p class="subtitle">{{ $book['edition'] }} Edition · {{ $book['copyright'] }}</p>
        <table>
            <tr><th>Campo</th><th>Valor</th></tr>
            <tr><td>Edición</td><td>{{ $book['edition'] }}</td></tr>
            <tr><td>Año de Copyright</td><td>{{ $book['copyright'] }}</td></tr>
            <tr><td>Idioma</td><td>{{ $book['language'] }}</td></tr>
            <tr><td>Páginas</td><td>{{ $book['pages'] }}</td></tr>
            <tr><td>Autor</td><td><a href="/authors/{{ $book['author_id'] }}" class="link">{{ $book['author'] }}</a></td></tr>
            <tr><td>Editorial</td><td><a href="/publishers/{{ $book['publisher_id'] }}" class="link">{{ $book['publisher'] }}</a></td></tr>
        </table>
    </div>
@endsection