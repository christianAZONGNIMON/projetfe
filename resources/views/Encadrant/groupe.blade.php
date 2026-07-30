@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- En-tête -->
    <div class="p-3 text-white rounded-3 mb-4 d-flex align-items-center" style="background: linear-gradient(90deg, #6366f1 0%, #a855f7 100%);">
        <h4 class="mb-0">👥 Mes Groupes Encadrés</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        @forelse($groupes as $groupe)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-header text-white fw-bold py-3" style="background: linear-gradient(90deg, #6366f1 0%, #a855f7 100%);">
                        <span>{{ $groupe->nom }}</span>
                        <span class="badge bg-light text-dark float-end">Groupe #{{ $groupe->id }}</span>
                    </div>
                    <div class="card-body">
                        <!-- Sujet associé -->
                        <h6 class="text-primary fw-bold mb-2">📌 Sujet attribué :</h6>
                        <p class="text-dark bg-light p-2 rounded border">
                            {{ $groupe->sujet->titre ?? 'Aucun sujet associé' }}
                        </p>

                        <!-- Liste des Étudiants -->
                        <h6 class="text-primary fw-bold mt-3 mb-2">🎓 Membres du groupe :</h6>
                        <ul class="list-group list-group-flush">
                            @forelse($groupe->etudiants as $etudiant)
                                <li class="list-group-item d-flex align-items-center py-2 px-0 border-0">
                                    <i class="fas fa-user-circle text-muted me-2 fa-lg"></i>
                                    <span class="fw-medium text-dark">{{ $etudiant->name ?? ($etudiant->nom . ' ' . $etudiant->prenom) }}</span>
                                    @if($groupe->chef_id == $etudiant->id)
                                        <span class="badge bg-warning text-dark ms-2" style="font-size: 0.75rem;">Chef de groupe</span>
                                    @endif
                                </li>
                            @empty
                                <li class="list-group-item text-muted fst-italic border-0 px-0">Aucun étudiant dans ce groupe.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm p-4 text-center text-muted">
                    <h5>Aucun groupe ne vous est attribué pour le moment.</h5>
                    <p class="mb-0">Dès qu'un groupe d'étudiants choisira l'un de vos sujets, il apparaîtra ici.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection