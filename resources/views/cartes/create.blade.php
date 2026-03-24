@extends('layout')

@section('content')
    <h2>Ajouter une carte</h2>

    <form action="{{ route('cartes.store') }}" method="POST">
        @csrf
        <label>Numero carte :</label><br>
        <input type="text" name="numero_carte"><br>

        <label>Date expiration :</label><br>
        <input type="date" name="date_expiration"><br>

        <label>Stagiaire :</label><br>
        <select name="stagiaire_id">
            @foreach($stagiaires as $stagiaire)
                <option value="{{ $stagiaire->id }}">{{ $stagiaire->nom }} {{ $stagiaire->prenom }}</option>
            @endforeach
        </select><br><br>

        <button type="submit">Enregistrer</button>
    </form>
@endsection
