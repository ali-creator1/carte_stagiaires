@extends('layout')

@section('content')
    <h2>Ajouter un stagiaire</h2>

    <form action="{{ route('stagiaires.store') }}" method="POST">
        @csrf
        <label>Nom :</label><br>
        <input type="text" name="nom"><br>

        <label>Prenom :</label><br>
        <input type="text" name="prenom"><br>

        <label>Age :</label><br>
        <input type="number" name="age"><br><br>

        <button type="submit">Enregistrer</button>
    </form>
@endsection
