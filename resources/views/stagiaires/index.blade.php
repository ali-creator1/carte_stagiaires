@extends('layout')

@section('content')
    <h2>liste des stagiaires</h2>
    <a href="{{ route('stagiaires.create') }}">Ajouter un stagiaire</a>

    <table>
        <tr>
            <th>Nom</th>
            <th>Prenom</th>
            <th>Age</th>
            <th>Carte</th>
            <th>Actions</th>
        </tr>
        @foreach($stagiaires as $stagiaire)
            <tr>
                <td>{{ $stagiaire->nom }}</td>
                <td>{{ $stagiaire->prenom }}</td>
                <td>{{ $stagiaire->age }}</td>
                <td>
                    @if($stagiaire->carte)
                        {{ $stagiaire->carte->numero_carte }}
                    @else
                        aucune carte
                    @endif
                </td>
                <td>
                    <a href="{{ route('stagiaires.show', $stagiaire->id) }}">Afficher</a>
                    <a href="{{ route('stagiaires.edit', $stagiaire->id) }}">Modifier</a>
                    <form action="{{ route('stagiaires.destroy', $stagiaire->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
