@extends('layouts.app')

@section('title', 'Tous les Sujets - Chef de Département')

@section('content')
<div class="container-fluid p-3">

    {{-- Messages de confirmation --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-3">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm mb-3">
            <i class="bi bi-x-circle me-2"></i>{{ session('error') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark m-0">
                <i class="bi bi-journal-text me-2 text-primary"></i>Vue d'Ensemble des Sujets
            </h4>
            <p class="text-muted small m-0">Suivi des propositions d'encadrants et de leur attribution aux groupes</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Sujet</th>
                            <th>Proposé par (Encadrant)</th>
                            <th>Statut</th>
                            <th>Groupe Attribué</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sujets as $sujet)
                            <tr>
                                {{-- Titre & Description --}}
                                <td>
                                    <span class="fw-bold text-dark d-block">{{ $sujet->titre }}</span>
                                    <small class="text-muted">{{ Str::limit($sujet->description, 80) }}</small>
                                </td>

                                {{-- Encadrant --}}
                                <td>
                                    @if($sujet->encadrant)
                                        <span class="fw-semibold text-secondary">
                                            <i class="bi bi-person-badge me-1"></i>
                                            {{ $sujet->encadrant->name ?? ($sujet->encadrant->nom . ' ' . $sujet->encadrant->prenom) }}
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted border">Non renseigné</span>
                                    @endif
                                </td>

                                {{-- Statut --}}
                                <td>
                                    @if($sujet->statut == 'disponible')
                                        <span class="badge bg-success px-3 py-2">Disponible</span>
                                    @elseif($sujet->statut == 'refuse')
                                        <span class="badge bg-danger px-3 py-2">Refusé</span>
                                    @elseif($sujet->statut == 'occupe')
                                        <span class="badge bg-primary px-3 py-2">Occupé / Attribué</span>
                                    @else
                                        <span class="badge bg-warning text-dark px-3 py-2">En attente</span>
                                    @endif
                                </td>

                                {{-- Groupe Attribué --}}
                                <td>
                                    @if($sujet->groupe)
                                        <span class="fw-bold text-primary">
                                            <i class="bi bi-people me-1"></i> {{ $sujet->groupe->nom ?? $sujet->groupe->nom_groupe }}
                                        </span>
                                    @else
                                        <span class="text-muted small">Aucun groupe</span>
                                    @endif
                                </td>

                                {{-- Actions du Chef de Département --}}
                                <td class="text-end pe-4">
                                    @if($sujet->statut == 'en_attente')
                                        <!-- Bouton Valider -->
                                        <form action="{{ route('chef departement.sujets.valider', $sujet->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success me-1">
                                                <i class="bi bi-check-lg"></i> Valider
                                            </button>
                                        </form>

                                        <!-- Bouton Refuser -->
                                        <form action="{{ route('chef departement.sujets.refuser', $sujet->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-x-lg"></i> Refuser
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small">Aucune action requise</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Aucun sujet soumis pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection