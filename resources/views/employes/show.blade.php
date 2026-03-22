@extends('layouts.app')

@section('content')
    <p>Employé / Voitures / Trajets / Campus</p>
    
    {{-- AFFICHAGE DU MESSAGE D'ERREUR BUS (EN ROUGE) --}}
    @if(session('bus_error'))
        <div style="color: red; font-weight: bold; padding: 10px; border: 1px solid red; margin-bottom: 20px;">
            {{ session('bus_error') }}
        </div>
    @endif

    {{-- AFFICHAGE DES AUTRES MESSAGES DE SESSION (Slide 20) --}}
    @foreach (['error', 'info', 'success'] as $msg)
        @if(session()->has($msg))
            <div style="background-color: #f8d7da; padding: 10px; margin-bottom: 20px;">
                {{ session($msg) }}
            </div>
        @endif
    @endforeach

    <h3><u>Profil Employé</u></h3>

    <x-info-card title="Informations principales de M. {{ strtoupper($employe->nom) }}">
        <p><strong>Nom :</strong> {{ $employe->nom }}</p>
        <p><strong>Prénom :</strong> {{ $employe->prenom }}</p>
        <p><strong>Email :</strong> {{ $employe->email }}</p>
    </x-info-card>

    <h4>Activité</h4>
    <p><strong>Statut :</strong> <x-status-badge>{{ $employe->getStatut() }}</x-status-badge></p>

    <div style="margin-top: 20px;">
        @foreach($employe->voitures as $index => $v)
            <p>Voiture {{ $index + 1 }} <x-btn-voir :href="route('voitures.show', $v->id)" /></p>
        @endforeach
    </div>
@endsection