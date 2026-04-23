@extends('layout')

@section('title', 'Gestion des Projets')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Liste des Projets</h2>
        <a href="{{ route('projects.create') }}" class="btn btn-primary">Ajouter un Projet</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Titre</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $project)
                <tr>
                    <td class="td-image">
                        @if($project->image)
                            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}">
                        @else
                            <span>Pas d'image</span>
                        @endif
                    </td>
                    <td>{{ $project->title }}</td>
                    <td>{{ Str::limit($project->description, 50) }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('projects.edit', $project) }}" class="btn btn-secondary">Modifier</a>
                            <form id="delete-project-{{ $project->id }}" action="{{ route('projects.destroy', $project) }}" method="POST">
                                @csrf
                                @method('DELETE')
                            </form>
                            <button type="submit" form="delete-project-{{ $project->id }}" class="btn btn-danger">Supprimer</button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
