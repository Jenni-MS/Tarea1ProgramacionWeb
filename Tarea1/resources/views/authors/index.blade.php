@extends('layouts.app')
 
@section('title', 'Autores')
 
@section('content')
    <h1>Autores</h1>
    <div class="card-grid">
        @foreach ($authors as $author)
            <div class="card">
                <h2><a href="/authors/{{ $author['id'] }}">{{ $author['name'] }}</a></h2>
                <p><strong>Nacionalidad:</strong> {{ $author['nationality'] }}</p>
                <p><strong>Año de nacimiento:</strong> {{ $author['birth_year'] }}</p>
                <p><strong>Campos:</strong> {{ $author['fields'] }}</p>
                <span class="meta">{{ count($author['books']) }} libros</span>
            </div>
        @endforeach
    </div>
@endsection