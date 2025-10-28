@extends('layout')

@section('title', 'Nueva Categoría')

@section('content')
    <div class="card">
        <h1>Nueva Categoría</h1>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nombre:</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                @error('name')
                    <span style="color: red; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Descripción:</label>
                <textarea id="description" name="description">{{ old('description') }}</textarea>
                @error('description')
                    <span style="color: red; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-success">Guardar</button>
                <a href="{{ route('categories.index') }}" class="btn btn-danger">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
