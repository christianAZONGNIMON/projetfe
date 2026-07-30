<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MY-PFE - Messagerie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --sidebar-green: #2ecc71;
            --sidebar-blue: #3b82f6;
            --brand-purple: #7a52de;
            --main-bg: #f4f6f9;
        }

        body {
            background-color: var(--main-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .top-navbar {
            background-color: #ffffff;
            padding: 15px 30px;
            border-bottom: 1px solid #e5e7eb;
        }

        .brand-title {
            color: var(--brand-purple);
            font-weight: 800;
            font-size: 28px;
            letter-spacing: 1px;
        }

        .sidebar {
            width: 250px;
            min-height: calc(100vh - 70px);
            background-color: #ffffff;
            border-right: 1px solid #e5e7eb;
        }

        .user-header-green {
            background-color: var(--sidebar-green);
            color: white;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
        }

        .user-header-blue {
            background-color: var(--sidebar-blue);
            color: white;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li a, .sidebar-menu li button {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 20px;
            color: #6b7280;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s;
            width: 100%;
            border: none;
            background: none;
            text-align: left;
        }

        /* Style actif pour Étudiant */
        .sidebar-menu.student-menu li.active a,
        .sidebar-menu.student-menu li a:hover,
        .sidebar-menu.student-menu li button:hover {
            background-color: #e8f8f0;
            color: var(--sidebar-green);
            border-left: 4px solid var(--sidebar-green);
        }

        /* Style actif pour Encadrant */
        .sidebar-menu.teacher-menu li.active a,
        .sidebar-menu.teacher-menu li a:hover,
        .sidebar-menu.teacher-menu li button:hover {
            background-color: #eff6ff;
            color: var(--sidebar-blue);
            border-left: 4px solid var(--sidebar-blue);
        }

        .chat-box {
            height: 480px;
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>

    <!-- BARRE SUPÉRIEURE -->
    <header class="top-navbar d-flex justify-content-between align-items-center">
        <div class="brand-title">MY-PFE</div>
        <div class="dropdown">
            <button class="btn btn-link text-dark text-decoration-none dropdown-toggle p-0" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle fs-5 me-1"></i>
                <span>{{ Auth::user()->name ?? (Auth::user()->nom . ' ' . Auth::user()->prenom) }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </header>

    <div class="d-flex">
        <!-- MENU LATÉRAL DYNAMIQUE (ÉTU / ENCADRANT) -->
        <aside class="sidebar">
            @if(Auth::user()->role === 'encadrant' || Auth::user()->role === 'enseignant')
                <!-- Entête et Menu Encadrant -->
                <div class="user-header-blue">
                    <i class="bi bi-person-badge fs-3"></i>
                    <span>Espace Encadrant</span>
                </div>

                <ul class="sidebar-menu teacher-menu">
                    <li class="{{ Route::is('Encadrant.dashboard*') ? 'active' : '' }}">
                        <a href="{{ route('Encadrant.dashboard') }}"><i class="bi bi-speedometer2"></i> Tableau de Bord</a>
                    </li>
                    <li class="{{ Route::is('Encadrant.sujets*') ? 'active' : '' }}">
                        <a href="{{ route('Encadrant.sujets') }}"><i class="bi bi-journal-text"></i> Mes Sujets</a>
                    </li>
                    <li class="{{ Route::is('Encadrant.groupes*') ? 'active' : '' }}">
                        <a href="{{ route('Encadrant.groupes') }}"><i class="bi bi-people"></i> Mes Groupes</a>
                    </li>
                    <li class="{{ Route::is('Encadrant.livrables*') || Route::is('encadrant.livrables*') ? 'active' : '' }}">
                        <a href="{{ route('Encadrant.livrables') }}"><i class="bi bi-file-earmark-check"></i> Livrables Reçus</a>
                    </li>
                    <li class="{{ Route::is('etudiant.messagerie*') || Route::is('Encadrant.messagerie*') ? 'active' : '' }}">
                        <a href="{{ route('etudiant.messagerie') }}"><i class="bi bi-chat-dots"></i> Messagerie</a>
                    </li>
                    <li class="mt-4">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-danger">
                                <i class="bi bi-box-arrow-right"></i> Déconnexion
                            </button>
                        </form>
                    </li>
                </ul>
            @else
                <!-- Entête et Menu Étudiant -->
                <div class="user-header-green">
                    <i class="bi bi-person-circle fs-3"></i>
                    <span>Espace Étudiant</span>
                </div>

                <ul class="sidebar-menu student-menu">
                    <li class="{{ Route::is('etudiant.dashboard*') ? 'active' : '' }}">
                        <a href="{{ route('etudiant.dashboard') }}"><i class="bi bi-speedometer2"></i> Tableau de Bord</a>
                    </li>
                    <li class="{{ Route::is('etudiant.groupe*') ? 'active' : '' }}">
                        <a href="{{ route('etudiant.groupe') }}">
                            <i class="fa-solid fa-users me-2"></i> Mon Groupe
                        </a>
                    </li>
                    <li class="{{ Route::is('etudiant.livrables*') ? 'active' : '' }}">
                        <a href="{{ route('etudiant.livrables') }}"><i class="bi bi-file-earmark-check"></i> Livrables</a>
                    </li>
                    <li class="{{ Route::is('etudiant.messagerie*') ? 'active' : '' }}">
                        <a href="{{ route('etudiant.messagerie') }}"><i class="bi bi-chat-dots"></i> Messagerie</a>
                    </li>
                    <li class="mt-4">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-danger">
                                <i class="bi bi-box-arrow-right"></i> Déconnexion
                            </button>
                        </form>
                    </li>
                </ul>
            @endif
        </aside>

        <!-- CONTENU PRINCIPAL -->
        <main class="flex-grow-1 p-4">
            <div class="mb-4">
                <h4 class="fw-bold text-dark mb-1"><i class="bi bi-chat-dots me-2 text-primary"></i>Messagerie de Groupe</h4>
                <p class="text-muted small">Échanges entre les étudiants du groupe et leur encadrant.</p>
            </div>

            <div class="row g-3">
                <!-- GROUPES -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-header bg-white fw-bold py-3 border-bottom-0">
                            Groupe de PFE
                        </div>
                        <div class="list-group list-group-flush">
                            @forelse($groupes as $groupe)
                                <a href="{{ route('etudiant.messagerie', ['groupe_id' => $groupe->id]) }}" 
                                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 {{ $selectedGroupeId == $groupe->id ? 'active' : '' }}">
                                    <div>
                                        <div class="fw-semibold">{{ $groupe->nom ?? ('Groupe #' . $groupe->id) }}</div>
                                        <small class="{{ $selectedGroupeId == $groupe->id ? 'text-white-50' : 'text-muted' }}">
                                            Canal de discussion
                                        </small>
                                    </div>
                                    <i class="bi bi-chevron-right small"></i>
                                </a>
                            @empty
                                <div class="p-3 text-muted small text-center">
                                    Aucun groupe associé pour le moment.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- ZONE DE DISCUSSION -->
                <div class="col-md-8">
                    <div class="chat-box d-flex flex-column shadow-sm">
                        <!-- Messages -->
                        <div class="flex-grow-1 p-3 overflow-auto">
                            @forelse($messages as $msg)
                                <div class="d-flex mb-3 {{ $msg->sender_id == Auth::id() ? 'justify-content-end' : 'justify-content-start' }}">
                                    <div class="p-3 rounded-3 {{ $msg->sender_id == Auth::id() ? 'bg-primary text-white' : 'bg-light border text-dark' }}" style="max-width: 75%;">
                                        <div class="fw-bold extra-small mb-1 opacity-75" style="font-size: 11px;">
                                            {{ $msg->sender->nom ?? ($msg->sender->name ?? 'Utilisateur') }}
                                        </div>
                                        <p class="mb-1 small" style="white-space: pre-line;">{{ $msg->contient }}</p>
                                        <span class="d-block text-end extra-small opacity-75" style="font-size: 10px;">
                                            {{ $msg->created_at ? $msg->created_at->format('H:i') : '' }}
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <div class="h-100 d-flex flex-column justify-content-center align-items-center text-muted">
                                    <i class="bi bi-chat-square-text fs-1 mb-2"></i>
                                    <p class="small">Aucun message dans ce groupe pour le moment.</p>
                                </div>
                            @endforelse
                        </div>

                        <!-- Formulaire d'envoi -->
                        @if($selectedGroupeId)
                            <div class="p-3 border-top bg-white rounded-bottom">
                                <form action="{{ route('messagerie.send') }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    <input type="hidden" name="groupe_id" value="{{ $selectedGroupeId }}">
                                    <input type="text" name="contient" class="form-control" placeholder="Écrivez un message au groupe..." required autocomplete="off">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="bi bi-send-fill"></i>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>