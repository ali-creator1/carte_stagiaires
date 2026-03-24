@extends('layout')

@section('content')
    <h2>Modifier une carte</h2>

    <form action="{{ route('cartes.update', $carte->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Numero carte :</label><br>
        <input type="text" name="numero_carte" value="{{ $carte->numero_carte }}"><br>

        <label>Date expiration :</label><br>
        <input type="date" name="date_expiration" value="{{ $carte->date_expiration }}"><br>

        <label>Stagiaire :</label><br>
        <select name="stagiaire_id">
            @foreach($stagiaires as $stagiaire)
                <option value="{{ $stagiaire->id }}" {{ $stagiaire->id == $carte->stagiaire_id ? 'selected' : '' }}>
                    {{ $stagiaire->nom }} {{ $stagiaire->prenom }}
                </option>
            @endforeach
        </select><br><br>

        <button type="submit">Mettre a jour</button>
    </form>
@endsection
