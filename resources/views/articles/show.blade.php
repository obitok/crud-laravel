@extends('layout')

@section('title', $article->title)

@section('content')
    <div class="card">
        <div class="header-actions">
            <h1>{{ $article->title }}</h1>
            <div class="actions">
                <a href="{{ route('articles.edit', $article) }}" class="btn btn-primary">Editar</a>
                <a href="{{ route('articles.index') }}" class="btn btn-danger">Volver</a>
            </div>
        </div>

        <p><strong>Categoría:</strong> {{ $article->category->name }}</p>
        <p><strong>Fecha:</strong> {{ $article->created_at->format('d/m/Y H:i') }}</p>
        
        <hr style="margin: 1.5rem 0; border: none; border-top: 1px solid #ddd;">
        
        <div style="line-height: 1.6;">
            {{ $article->content }}
        </div>
    </div>
@endsection
