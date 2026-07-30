@extends('layouts.app')

@section('content')
<div class="container-fluid p-3">

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold m-0"><i class="bi bi-journal-text me-2"></i> Mes Sujets de Mémoire</h4>
        <!-- Bouton pour ouvrir la modale d'ajout -->
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAjoutSujet">
            <i class="bi bi-plus-lg me-1"></i> Proposer un Sujet
        </button>
    </div>

    <!-- Tableau des sujets -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-3">Titre</th>
                            <th>Description</th>
                            <th>Statut</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sujets as $sujet)
                            <tr>
                                <td class="ps-3 fw-bold">{{ $sujet->titre }}</td>
                                <td>{{ Str::limit($sujet->description, 60) }}</td>
                                <td>
                                    @if($sujet->statut == 'disponible')
                                        <span class="badge bg-success">Disponible</span>
                                    @elseif($sujet->statut == 'occupe')
                                        <span class="badge bg-primary">Occupé</span>
                                    @elseif($sujet->statut == 'refuse')
                                        <span class="badge bg-danger">Refusé</span>
                                    @else
                                        <span class="badge bg-warning text-dark">En attente</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ \Carbon\Carbon::parse($sujet->created_at)->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Aucun sujet proposé pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Modal Ajout Sujet -->
<div class="modal fade" id="modalAjoutSujet" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('Encadrant.sujets.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Proposer un nouveau sujet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Titre du sujet</label>
                        <input type="text" name="titre" class="form-control" placeholder="Entrez le titre du sujet" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description / Objectifs</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Description détaillée..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection