@extends('layouts.app')

@section('title', 'Calendrier & Programme - MYPFE')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark m-0">
            <i class="bi bi-calendar3 me-2 text-primary"></i>Programme & Événements
        </h4>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            @if($evenements->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x fs-1 text-muted d-block mb-3"></i>
                    <h5 class="text-muted">Aucun événement programmé par le Chef de Département.</h5>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Événement</th>
                                <th>Type</th>
                                <th>Date Début</th>
                                <th>Date Fin</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($evenements as $evt)
                                <tr>
                                    <td class="fw-bold text-dark">{{ $evt->titre }}</td>
                                    <td>
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                            {{ $evt->type ?? 'Général' }}
                                        </span>
                                    </td>
                                    <td>
                                        <i class="bi bi-clock me-1 text-muted"></i>
                                        {{ \Carbon\Carbon::parse($evt->date_debut)->format('d/m/Y à H:i') }}
                                    </td>
                                    <td>
                                        @if($evt->date_fin)
                                            <i class="bi bi-clock-history me-1 text-muted"></i>
                                            {{ \Carbon\Carbon::parse($evt->date_fin)->format('d/m/Y à H:i') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-muted small">
                                        {{ $evt->description ?? 'Aucune description' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection