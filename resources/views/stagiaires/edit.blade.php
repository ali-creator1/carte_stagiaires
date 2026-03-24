@extends('layout')

@section('content')
    <h2>Modifier un stagiaire</h2>

    <form action="{{ route('stagiaires.update', $stagiaire->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nom :</label><br>
        <input type="text" name="nom" value="{{ $stagiaire->nom }}"><br>

        <label>Prenom :</label><br>
        <input type="text" name="prenom" value="{{ $stagiaire->prenom }}"><br>

        <label>Age :</label><br>
        <input type="number" name="age" value="{{ $stagiaire->age }}"><br><br>

        <button type="submit">Mettre a jour</button>
    </form>
@endsection
