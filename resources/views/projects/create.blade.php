@extends('layout')

@section('title', 'Ajouter un Projet')

@section('content')
    <h2>Ajouter un Projet</h2>

    <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="title">Titre :</label>
        <input type="text" id="title" name="title" required>

        <label for="description">Description :</label>
        <textarea id="description" name="description" rows="5" required></textarea>

        <label for="image">Image du projet :</label>
        <input type="file" id="image" name="image" accept="image/*">

        <label for="link">Lien du projet (URL) :</label>
        <input type="url" id="link" name="link">

        <button type="submit" class="btn btn-primary">Enregistrer le Projet</button>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary" style="display:block; text-align:center; margin-top:10px;">Annuler</a>
    </form>
@endsection
