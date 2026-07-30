@extends('layouts.app')

@section('content')
<!-- Charger les CSS de FullCalendar ici -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet" />

<style>
    /* Ajustement pour éviter toute superposition avec les bordures */
    #calendar {
        background-color: #ffffff;
        min-height: 600px;
    }
    .fc .fc-toolbar-title {
        font-size: 1.25rem;
        font-weight: 600;
    }
    .fc .fc-button-primary {
        background-color: #6366f1;
        border-color: #6366f1;
    }
</style>

<div class="container-fluid py-4">
    <!-- En-tête avec bouton Ajouter -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">📅 Calendrier</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEventModal">
            + Ajouter un événement
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Zone du Calendrier -->
    <div class="card shadow-sm border-0 rounded-3 p-4">
        <div id="calendar"></div>
    </div>
</div>

<!-- Modal : Ajouter un événement -->
<div class="modal fade" id="addEventModal" tabindex="-1" aria-labelledby="addEventModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="addEventModalLabel">Ajouter un événement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('chef departement.events.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small text-muted">Titre</label>
                        <input type="text" name="titre" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-muted">Date début</label>
                        <input type="date" name="date_debut" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-muted">Date fin</label>
                        <input type="date" name="date_fin" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-muted">Type</label>
                        <input type="text" name="type" class="form-control" placeholder="Ex: Soutenance, Livrable...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-muted">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-4">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Integration JS de FullCalendar -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/fr.js"></script>

<!-- Integration JS de FullCalendar -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/fr.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        if (calendarEl) {
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'fr',
                headerToolbar: {
                    left: 'title',
                    center: '',
                    right: 'prev,next'
                },
                // Récupération des événements via la fonction url() de Laravel
                events: "{{ url('/chef departement/events') }}",
                eventColor: '#6366f1'
            });
            calendar.render();
        }
    });
</script>
@endsection