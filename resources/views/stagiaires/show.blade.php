@extends('layout')

@section('content')
    <h2>Details de Stagiaire</h2>

    <p><strong>Nom :</strong> {{ $stagiaire->nom }}</p>
    <p><strong>Prenom :</strong> {{ $stagiaire->prenom }}</p>
    <p><strong>Age :</strong> {{ $stagiaire->age }}</p>

    <h3>Carte associee</h3>

    <p><strong>Numero :</strong> {{ $stagiaire->carte->numero_carte ?? '' }}</p>
    <p><strong>Date expiration :</strong> {{ $stagiaire->carte->date_expiration ?? '' }}</p>
@endsection
