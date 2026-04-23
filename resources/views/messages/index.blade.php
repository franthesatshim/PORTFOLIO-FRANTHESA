@extends('layout')

@section('title', 'Messages Reçus')

@section('content')
    <h2>Messages Reçus</h2>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Message</th>
            </tr>
        </thead>
        <tbody>
            @forelse($messages as $message)
                <tr>
                    <td>{{ $message->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $message->nom }}</td>
                    <td>{{ $message->email }}</td>
                    <td>{{ $message->message }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;">Aucun message reçu pour le moment.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
