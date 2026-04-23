@extends('layout')

@section('title', 'Modifier le Projet')

@section('content')
    <h2>Modifier le Projet</h2>

    <form action="{{ route('projects.update', $project) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="title">Titre :</label> 
        <input type="text" id="title" name="title" value="{{ $project->title }}" required>

        <label for="description">Description :</label>
        <textarea id="description" name="description" rows="5" required>{{ $project->description }}</textarea>

        <label for="image">Changer l'image (optionnel) :</label>
        <input type="file" id="image" name="image" accept="image/*">

        <label for="link">Lien du projet (URL) :</label>
        <input type="url" id="link" name="link" value="{{ $project->link }}">

        <button type="submit" class="btn btn-primary">Mettre à jour le Projet</button>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary" style="display:block; text-align:center; margin-top:10px;">Annuler</a>
    </form>
@endsection
