@extends('layouts.app')

@section('content')
<div class="container-fluid p-3">

    <!-- Bloc 1 : Sujets -->
    <div class="card border-0 shadow-sm mb-3 rounded-3">
        <div class="card-body p-3">
            <div class="d-flex align-items-center gap-2 text-success mb-1">
                <i class="bi bi-journal-text fs-5"></i>
                <span class="fw-semibold small">Sujets</span>
            </div>
            <h4 class="fw-bold m-0 text-dark">{{ $totalSujets ?? 0 }}</h4>
        </div>
    </div>

    <!-- Bloc 2 : Propositions -->
    <div class="card border-0 shadow-sm mb-3 rounded-3">
        <div class="card-body p-3">
            <div class="d-flex align-items-center gap-2 text-info mb-1">
                <i class="bi bi-check-circle fs-5"></i>
                <span class="fw-semibold small">Propositions</span>
            </div>
            <h4 class="fw-bold m-0 text-dark">{{ $totalPropositions ?? 0 }}</h4>
        </div>
    </div>

    <!-- Actions rapides -->
    <h6 class="fw-bold text-dark mb-3">Actions rapides</h6>
    <div class="card border-0 shadow-sm mb-4 rounded-3">
        <div class="card-body p-3">
            <a href="{{ route('chef departement.sujets') }}" class="btn btn-light border btn-sm text-secondary">
                <i class="bi bi-list-check me-1"></i> Liste des sujets
            </a>
        </div>
    </div>

    <!-- Bas de page : Activités & Événements -->
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 rounded-3">
                <div class="card-body p-3">
                    <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-activity me-2"></i> Activités récentes</h6>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-activity fs-2 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 rounded-3">
                <div class="card-body p-3">
                    <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-calendar3 me-2"></i> Événements à venir</h6>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-calendar-x fs-2 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection