<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MY-PFE - Messagerie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="row g-3">
        <!-- Contacts -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Discussions</div>
                <div class="list-group list-group-flush">
                    @forelse($contacts as $contact)
                        <a href="{{ route('messagerie.index', ['contact_id' => $contact->id]) }}" 
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ $selectedContactId == $contact->id ? 'active' : '' }}">
                            <div>
                                <strong>{{ $contact->name ?? ($contact->nom . ' ' . $contact->prenom) }}</strong>
                                <br><small class="text-muted">{{ ucfirst($contact->role) }}</small>
                            </div>
                        </a>
                    @empty
                        <div class="p-3 text-muted">Aucun interlocuteur attribué.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Zone de Chat -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm d-flex flex-column" style="height: 500px;">
                <div class="card-body overflow-auto flex-grow-1 p-3">
                    @forelse($messages as $msg)
                        <div class="d-flex mb-3 {{ $msg->sender_id == Auth::id() ? 'justify-content-end' : 'justify-content-start' }}">
                            <div class="p-3 rounded-3 {{ $msg->sender_id == Auth::id() ? 'bg-primary text-white' : 'bg-white border' }}" style="max-width: 75%;">
                                <p class="mb-1 small">{{ $msg->contenu }}</p>
                                <span class="d-block text-end extra-small opacity-75" style="font-size: 10px;">
                                    {{ $msg->created_at->format('H:i') }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted my-auto">Sélectionnez une discussion pour afficher les messages.</p>
                    @endforelse
                </div>

                @if($selectedContactId)
                <div class="card-footer bg-white border-top p-2">
                    <form action="{{ route('messagerie.send') }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <input type="hidden" name="receiver_id" value="{{ $selectedContactId }}">
                        <input type="text" name="contenu" class="form-control" placeholder="Écrivez votre message..." required>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i></button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
</body>
</html>