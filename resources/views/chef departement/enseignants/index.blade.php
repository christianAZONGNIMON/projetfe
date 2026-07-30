@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- En-tête vert/bleu style Maquette -->
    <div class="p-3 text-white rounded-3 mb-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(90deg, #0d9488 0%, #0284c7 100%);">
        <h4 class="mb-0">📱 Gestion des Enseignants</h4>
        <a href="{{ route('chef departement.enseignants.create') }}" class="btn btn-light btn-sm fw-bold">+ Ajouter un enseignant</a>
    </div>

    <!-- Alert Succès -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Tableau de la liste des Enseignants -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">
            <table class="table">
    <thead>
        <tr>
            <th>NOM</th>
            <th>PRÉNOM</th>
            <th>EMAIL</th>
        </tr>
    </thead>
    <tbody>
        @foreach($enseignants as $enseignant)
            @php
                // Découpe le champ 'name' au premier espace trouvé
                $parts = explode(' ', $enseignant->name, 2);
                $nom = $parts[0] ?? '';
                $prenom = $parts[1] ?? '';
            @endphp
            <tr>
                <td>{{ $nom }}</td>
                <td>{{ $prenom }}</td>
                <td>{{ $enseignant->email }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
        </div>
    </div>
</div>
@endsection