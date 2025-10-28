@extends('layout')

@section('title', 'Artículos')

@section('content')
    <div class="header-actions">
        <h1>Artículos</h1>
        <a href="{{ route('articles.create') }}" class="btn btn-primary">Nuevo Artículo</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Categoría</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($articles as $article)
                <tr>
                    <td>{{ $article->id }}</td>
                    <td>{{ $article->title }}</td>
                    <td>{{ $article->category->name }}</td>
                    <td>{{ $article->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('articles.show', $article) }}" class="btn btn-primary">Ver</a>
                            <a href="{{ route('articles.edit', $article) }}" class="btn btn-primary">Editar</a>
                            <form action="{{ route('articles.destroy', $article) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">No hay artículos registrados</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
