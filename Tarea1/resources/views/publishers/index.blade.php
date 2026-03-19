@extends('layouts.app')
 
@section('title', 'Editoriales')
 
@section('content')
    <h1>Editoriales</h1>
    <div class="card-grid">
        @foreach ($publishers as $publisher)
            <div class="card">
                <h2><a href="/publishers/{{ $publisher['id'] }}">{{ $publisher['name'] }}</a></h2>
                <p><strong>País:</strong> {{ $publisher['country'] }}</p>
                <p><strong>Fundada:</strong> {{ $publisher['founded'] }}</p>
                <p><strong>Género:</strong> {{ $publisher['genre'] }}</p>
                <span class="meta">{{ count($publisher['books']) }} libros</span>
            </div>
        @endforeach
    </div>
@endsection