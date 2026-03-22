@extends('layouts.app')
@section('content')
    <h2 style="text-align:center">Liste des employés</h2>
    <table>
        <thead>
            <tr><th>Nom</th><th>Prénom</th><th>Email</th><th>Action</th></tr>
        </thead>
        <tbody>
            @foreach($employes as $e)
            <tr>
                <td>{{ $e->nom }}</td>
                <td>{{ $e->prenom }}</td>
                <td>{{ $e->email }}</td>
                <td><x-btn-voir :href="route('employes.show', $e->id)" /></td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection