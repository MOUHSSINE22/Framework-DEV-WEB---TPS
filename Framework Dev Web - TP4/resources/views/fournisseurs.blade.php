@extends('layouts.app')

@section('title', 'Fournisseurs')

@section('content')
    <h1>Liste des fournisseurs</h1>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead><tr><th>ID</th><th>Nom</th><th>Ville</th></tr></thead>
        <tbody>
            @foreach ($fournisseurs as $fournisseur)
                <tr>
                    <td>{{ $fournisseur->id }}</td>
                    <td>{{ $fournisseur->nom }}</td>
                    <td>{{ $fournisseur->ville }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
