@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- En-tête Violet / Bleu style Maquette -->
    <div class="p-3 text-white rounded-3 mb-4 d-flex align-items-center" style="background: linear-gradient(90deg, #6366f1 0%, #a855f7 100%);">
        <h4 class="mb-0">👥 Liste des Groupes</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tableau de la liste des Groupes -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: linear-gradient(90deg, #6366f1 0%, #a855f7 100%);" class="text-white">
                    <tr>
                        <th class="py-3 ps-4" style="width: 35%;">Sommaire / Sujet</th>
                        <th class="py-3" style="width: 30%;">Enseignant (Encadrant)</th>
                        <th class="py-3" style="width: 35%;">Étudiants</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($groupes as $groupe)
                        <tr>
                            <!-- Sujet / Sommaire -->
                            <td class="ps-4">
                                <span class="fw-bold text-dark d-block">
                                    {{ $groupe->sujet->titre ?? 'Aucun sujet sélectionné' }}
                                </span>
                                <small class="text-muted">Groupe #{{ $groupe->id }} - {{ $groupe->nom }}</small>
                            </td>

                            <!-- Enseignant / Encadrant du sujet -->
                            <td>
                                @if($groupe->sujet && $groupe->sujet->encadrant)
                                    <span class="badge bg-primary text-white p-2 rounded-pill">
                                        👨‍🏫 {{ $groupe->sujet->encadrant->name }}
                                    </span>
                                @elseif($groupe->encadrant)
                                    <span class="badge bg-primary text-white p-2 rounded-pill">
                                        👨‍🏫 {{ $groupe->encadrant->name }}
                                    </span>
                                @else
                                    <span class="text-muted fst-italic">Aucun encadrant associé</span>
                                @endif
                            </td>

                            <!-- Colonne Étudiants -->
                            <td>
                                {{-- 1. Affichage via les étudiants reliés au groupe --}}
                                @if($groupe->etudiants && $groupe->etudiants->count() > 0)
                                    @foreach($groupe->etudiants as $etudiant)
                                        <div class="d-flex align-items-center mb-1">
                                            <i class="fas fa-user-circle fa-fw text-primary me-2"></i>
                                            <span class="fw-medium text-dark">
                                                {{ $etudiant->name }}
                                                @if($groupe->chef_id == $etudiant->id)
                                                    <span class="badge bg-warning text-dark ms-1" style="font-size: 0.7rem;">Chef</span>
                                                @endif
                                            </span>
                                        </div>
                                    @endforeach

                                {{-- 2. Sécurité : Si la relation etudiants est vide mais que le chef_id existe --}}
                                @elseif($groupe->chef)
                                    <div class="d-flex align-items-center mb-1">
                                        <i class="fas fa-user-circle fa-fw text-primary me-2"></i>
                                        <span class="fw-medium text-dark">
                                            {{ $groupe->chef->name }}
                                            <span class="badge bg-warning text-dark ms-1" style="font-size: 0.7rem;">Chef</span>
                                        </span>
                                    </div>
                                @else
                                    <span class="text-muted">Aucun étudiant dans ce groupe</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">
                                Aucun groupe n'a été créé pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection