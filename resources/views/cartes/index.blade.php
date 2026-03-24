@extends('layout')

@section('content')
    <h2>liste des cartes</h2>
    <a href="{{ route('cartes.create') }}">Ajouter une carte</a>

    <table>
        <tr>
            <th>numero carte</th>
            <th>Date expiration</th>
            <th>Stagiaire</th>
            <th>Actions</th>
        </tr>
        @foreach($cartes as $carte)
            <tr>
                <td>{{ $carte->numero_carte }}</td>
                <td>{{ $carte->date_expiration }}</td>
                <td>{{ $carte->stagiaire->nom }}</td>
                <td>
                    <a href="{{ route('cartes.show', $carte->id) }}">Afficher</a>
                    <a href="{{ route('cartes.edit', $carte->id) }}">Modifier</a>
                    <form action="{{ route('cartes.destroy', $carte->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
