@extends('layouts.app')

@section('content')
    <p>Employés / Voitures / Création</p>
    
    <x-info-card title="Ajouter une voiture pour {{ $employe->prenom }} {{ $employe->nom }}">
        <p style="color: #666; font-style: italic;">
            Pour accéder au profil de cet employé, vous devez d'abord lui attribuer un véhicule.
        </p>
        <hr>
        
        <form action="{{ route('voitures.store') }}" method="POST" style="margin-top: 20px;">
            @csrf
            <input type="hidden" name="employe_id" value="{{ $employe_id }}">
            
            <div style="margin-bottom: 20px;">
                <label><strong>Modèle du véhicule :</strong></label><br>
                <input type="text" name="modele" required placeholder="ex: Renault Clio" 
                       style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label><strong>Nombre de places (inférieur à 8 pour ne pas être un bus) :</strong></label><br>
                <input type="number" name="nb_places" required placeholder="ex: 5" 
                       style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            
            <button type="submit" style="background-color: #90ee90; padding: 12px 25px; border: 2px solid #76c776; cursor: pointer; font-weight: bold; border-radius: 5px;">
                Enregistrer le véhicule
            </button>
        </form>
    </x-info-card>
@endsection