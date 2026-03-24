@extends('layout')

@section('content')
    <h2>Details de la carte</h2>

    <p><strong>Numero carte :</strong> {{ $carte->numero_carte }}</p>
    <p><strong>Date expiration :</strong> {{ $carte->date_expiration }}</p>

    <h3>Stagiaire associe</h3>

    <p><strong>Nom :</strong> {{ $carte->stagiaire->nom }}</p>
    <p><strong>Prenom :</strong> {{ $carte->stagiaire->prenom }}</p>
    <p><strong>Age :</strong> {{ $carte->stagiaire->age }}</p>
@endsection
