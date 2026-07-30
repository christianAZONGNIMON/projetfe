@extends('layouts.app')

@section('title', 'Notifications - MYPFE')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark m-0">
            <i class="bi bi-bell me-2 text-primary"></i>Notifications & Annonces
        </h4>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            @if($notifications->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-bell-slash fs-1 text-muted d-block mb-3"></i>
                    <h5 class="text-muted">Aucune notification reçue pour le moment.</h5>
                </div>
            @else
                <div class="list-group list-group-flush">
                    @foreach($notifications as $notif)
                        <div class="list-group-item p-3 mb-2 border rounded-3 bg-light">
                            <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                                <h6 class="mb-1 fw-bold text-primary">{{ $notif->titre ?? 'Notification' }}</h6>
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ \Carbon\Carbon::parse($notif->created_at)->format('d/m/Y à H:i') }}
                                </small>
                            </div>
                            <p class="mb-1 text-secondary">{{ $notif->message }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-3">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection