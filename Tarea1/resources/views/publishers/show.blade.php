@extends('layouts.app')
 
@section('title', $publisher['name'])
 
@section('content')
    <a href="/publishers" class="back-link">← Volver a Editoriales</a>
    <div class="detail">
        <h1>{{ $publisher['name'] }}</h1>
        <p class="subtitle">{{ $publisher['country'] }} · Fundada en {{ $publisher['founded'] }}</p>
        <table>
            <tr><th>Campo</th><th>Valor</th></tr>
            <tr><td>País</td><td>{{ $publisher['country'] }}</td></tr>
            <tr><td>Año de Fundación</td><td>{{ $publisher['founded'] }}</td></tr>
            <tr><td>Género</td><td>{{ $publisher['genre'] }}</td></tr>
        </table>
 
        <h3 class="section-title">Libros</h3>
        <ul class="book-list">
            @foreach ($publisher['books'] as $book)
                <li><a href="/books/{{ $book['id'] }}">{{ $book['title'] }}</a></li>
            @endforeach
        </ul>
    </div>
@endsection