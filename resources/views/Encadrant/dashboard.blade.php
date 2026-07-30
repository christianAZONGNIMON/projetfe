@extends('layouts.app')

@section('content')
<div class="container-fluid p-3">
    <!-- Stat Cards Top Grid -->
    <div class="row g-3 mb-4">
        <!-- Bloc Groupes -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold m-0 text-dark">Groupes</h6>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">
                            {{ isset($groupes) ? $groupes->count() : 2 }} groupes
                        </span>
                    </div>
                    @if(isset($groupes) && $groupes->count() > 0)
                        @foreach($groupes->take(2) as $groupe)
                            <p class="text-muted small mb-1">Groupe : {{ $groupe->nom }}</p>
                        @endforeach
                    @else
                        <p class="text-muted small mb-1">Groupe de et1</p>
                        <p class="text-muted small mb-0">groupe 2</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Bloc Sujets -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold m-0 text-dark">Sujets</h6>
                        <span class="badge rounded-pill px-3 py-1" style="background:#f3e8ff; color:#7e22ce;">
                            {{ $sujetsCount ?? 3 }} sujets
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-secondary small">Disponibles</span>
                        <span class="fw-bold text-dark">{{ $sujetsDispo ?? 3 }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-secondary small">Non disponible</span>
                        <span class="fw-bold text-dark">{{ $sujetsNonDispo ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bloc Livrables -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold m-0 text-dark">Livrables</h6>
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">3 total</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-secondary small">Déposé</span>
                        <span class="fw-bold text-success">2</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-secondary small">Bloqué</span>
                        <span class="fw-bold text-danger">1</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bloc Événement prochain -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold m-0 text-dark">Prochain Événement</h6>
                        <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1" style="font-size:10px;">
                            {{ isset($prochainEvenement) ? $prochainEvenement->delai : 'Aucun' }}
   </span>
                 </div>
                   @if($prochainEvenement)
              <h6 class="fw-bold text-dark m-0">{{ $prochainEvenement->titre }}</h6>
              <p class="text-muted small mb-1">{{ $prochainEvenement->description }}</p>
              <small class="text-primary fw-bold">
              <i class="bi bi-clock me-1"></i> {{ $prochainEvenement->date_formatted }}
    </small>
               @else
                 <span class="text-muted">Aucun événement à venir</span>
               @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Bas de page : Groupes, Notifications & Activités -->
    <div class="row g-3">
        <!-- Groupes en cours -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 rounded-3">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold m-0 text-dark">Groupes en cours</h6>
                        <a href="#" class="text-primary small text-decoration-none">Voir tous</a>
                    </div>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-people fs-1 opacity-25"></i>
                        <p class="small text-muted mb-0 mt-2">Suivi des groupes attribués</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- BLOC NOTIFICATIONS (Diffusion Chef de département) -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 rounded-3">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold m-0 text-dark">📢 Notifications & Annonces</h6>
                        <span class="badge bg-primary rounded-pill">{{ isset($notifications) ? $notifications->count() : 0 }}</span>
                    </div>

                    @if(isset($notifications) && $notifications->count() > 0)
                        <div class="pe-1" style="max-height: 220px; overflow-y: auto;">
                            @foreach($notifications as $notif)
                                <div class="p-2 mb-2 rounded bg-light border-start border-3 border-primary">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold small text-dark">{{ $notif->titre ?? 'Notification' }}</span>
                                        <small class="text-muted" style="font-size: 10px;">
                                            {{ \Carbon\Carbon::parse($notif->date_envoi ?? $notif->created_at)->format('d/m H:i') }}
                                        </small>
                                    </div>
                                    <p class="mb-0 text-secondary small" style="font-size: 12px; line-height: 1.2;">
                                        {{ $notif->message }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-bell-slash fs-2 opacity-25"></i>
                            <p class="small text-muted mb-0 mt-2">Aucune notification reçue.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Activités Récentes -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 rounded-3">
                <div class="card-body p-3">
                    <h6 class="fw-bold mb-3 text-dark">Activités Récentes</h6>
                    
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; flex-shrink: 0;">
                            <i class="bi bi-plus fs-5"></i>
                        </div>
                        <div>
                            <p class="mb-0 small fw-semibold">sujet3 <span class="fw-normal text-muted">Nouveau sujet créé</span></p>
                            <small class="text-muted style-italic" style="font-size: 11px;">Il y a 7 heures</small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; flex-shrink: 0;">
                            <i class="bi bi-plus fs-5"></i>
                        </div>
                        <div>
                            <p class="mb-0 small fw-semibold">sujet2 <span class="fw-normal text-muted">Nouveau sujet créé</span></p>
                            <small class="text-muted style-italic" style="font-size: 11px;">Hier</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection