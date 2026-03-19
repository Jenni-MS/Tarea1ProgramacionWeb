@extends('layouts.app')
 
@section('title', $author['name'])
 
@section('content')
    <a href="/authors" class="back-link">← Volver a Autores</a>
    <div class="detail">
        <h1>{{ $author['name'] }}</h1>
        <p class="subtitle">{{ $author['nationality'] }} · Nacido en {{ $author['birth_year'] }}</p>
        <table>
            <tr><th>Campo</th><th>Valor</th></tr>
            <tr><td>Nacionalidad</td><td>{{ $author['nationality'] }}</td></tr>
            <tr><td>Año de Nacimiento</td><td>{{ $author['birth_year'] }}</td></tr>
            <tr><td>Áreas</td><td>{{ $author['fields'] }}</td></tr>
        </table>
 
        <h3 class="section-title">Libros</h3>
        <ul class="book-list">
            @foreach ($author['books'] as $book)
                <li><a href="/books/{{ $book['id'] }}">{{ $book['title'] }}</a></li>
            @endforeach
        </ul>
    </div>
@endsection