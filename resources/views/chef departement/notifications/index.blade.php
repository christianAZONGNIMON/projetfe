@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- En-tête Jaune / Doré style Maquette -->
    <div class="p-3 rounded-3 mb-4 d-flex align-items-center" style="background-color: #fef08a; color: #854d0e;">
        <h4 class="mb-0 fw-bold">🔔 Notifications</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Formulaire d'envoi au centre (Card Blanche) -->
    <div class="row justify-content-center mb-5">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 p-4">
                <form action="{{ route('chef departement.notifications.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Message</label>
                        <textarea name="message" class="form-control" rows="4" placeholder="Tapez votre message ici..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Cible</label>
                        <select name="cible" class="form-select" required>
                            <option value="">Sélectionner la cible</option>
                            <option value="tous">Tous </option>
                            <option value="etudiants">Etudiants</option>
                            <option value="enseignants">Enseignants</option>
                            <optgroup label="Groupes spécifiques">
                                @foreach($groupes as $groupe)
                                    <option value="Groupe #{{ $groupe->id }}">Groupe #{{ $groupe->id }} - {{ $groupe->nom ?? '' }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Date de notification (optionnelle)</label>
                        <input type="datetime-local" name="date_cible" class="form-control">
                    </div>

                    <button type="submit" class="btn w-100 fw-bold text-white py-2" style="background-color: #f59e0b; border-radius: 10px;">
                        ✈️ Envoyer la notification
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Historique des notifications en bas -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f59e0b;" class="text-white">
                    <tr>
                        <th class="py-3 ps-4" style="width: 40%;">MESSAGE</th>
                        <th class="py-3" style="width: 20%;">CIBLE</th>
                        <th class="py-3" style="width: 20%;">DATE D'ENVOI</th>
                        <th class="py-3" style="width: 20%;">DATE CIBLE</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notifications as $notif)
                        <tr>
                            <td class="ps-4 text-dark fw-bold">{{ $notif->message }}</td>
                            <td>
                                @switch(strtolower($notif->cible))
                                    @case('tous')
                                    @case('Tous')
                                        <span class="badge bg-primary rounded-pill px-3 py-2">Tous</span>
                                        @break
                                    @case('etudiants')
                                    @case('Etudiants')
                                        <span class="badge bg-info text-dark rounded-pill px-3 py-2">Étudiants</span>
                                        @break
                                    @case('enseignants')
                                    @case('Enseignants')
                                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Enseignants</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary rounded-pill px-3 py-2">{{ $notif->cible }}</span>
                                @endswitch
                            </td>
                            <td class="text-muted small">
                                {{ \Carbon\Carbon::parse($notif->date_envoi)->format('d/m/Y H:i') }}
                            </td>
                            <td class="text-muted small">
                                {{ $notif->date_cible ? \Carbon\Carbon::parse($notif->date_cible)->format('d/m/Y H:i') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                Aucune notification envoyée pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection