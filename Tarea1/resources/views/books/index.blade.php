@extends('layouts.app')
 
@section('title', 'Libros')
 
@section('content')
    <h1>Libros</h1>
    <div class="card-grid">
        @foreach ($books as $book)
            <div class="card">
                <h2><a href="/books/{{ $book['id'] }}">{{ $book['title'] }}</a></h2>
                <p><strong>Edición:</strong> {{ $book['edition'] }}</p>
                <p><strong>Año:</strong> {{ $book['copyright'] }}</p>
                <p><strong>Páginas:</strong> {{ $book['pages'] }}</p>
                <p><strong>Autor:</strong> <a href="/authors/{{ $book['author_id'] }}" style="color:#1a1a2e; font-weight:600; border-bottom:2px solid #e8c547; text-decoration:none;">{{ $book['author'] }}</a></p>
                <p><strong>Editorial:</strong> <a href="/publishers/{{ $book['publisher_id'] }}" style="color:#1a1a2e; font-weight:600; border-bottom:2px solid #e8c547; text-decoration:none;">{{ $book['publisher'] }}</a></p>
                <span class="meta">{{ $book['language'] }}</span>
            </div>
        @endforeach
    </div>
@endsection