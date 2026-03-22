@extends('layouts.app')
@section('content')
    <p style="color: #666;">Employés / Voitures / Trajets / Campus</p>
    <h3><u>Voiture</u></h3>

    <div style="display: flex; gap: 20px; margin-bottom: 30px;">
        <x-data-tile label="Modèle" :value="$voiture->modele" />
        <x-data-tile label="Nb Place" :value="$voiture->nb_places" />
    </div>

    <h3><u>Propriétaire</u></h3>
    <x-info-card title="Informations principales de M. {{ strtoupper($voiture->employe->nom) }}">
        <p><strong>Nom :</strong> {{ $voiture->employe->nom }}</p>
        <p><strong>Prénom :</strong> {{ $voiture->employe->prenom }}</p>
        <p><strong>Email :</strong> {{ $voiture->employe->email }}</p>
    </x-info-card>
@endsection