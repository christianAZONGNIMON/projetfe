<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MY-PFE - Notifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --sidebar-green: #2ecc71;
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

        .sidebar-menu li.active a,
        .sidebar-menu li a:hover,
        .sidebar-menu li button:hover {
            background-color: #e8f8f0;
            color: var(--sidebar-green);
            border-left: 4px solid var(--sidebar-green);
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
        <!-- MENU LATÉRAL ÉTUDIANT -->
        <aside class="sidebar">
            <div class="user-header-green">
                <i class="bi bi-person-circle fs-3"></i>
                <span>Espace Étudiant</span>
            </div>

            <ul class="sidebar-menu">
                <li class="{{ Route::is('etudiant.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('etudiant.dashboard') }}"><i class="bi bi-speedometer2"></i> Tableau de Bord</a>
                </li>
                <li class="{{ Route::is('etudiant.groupe*') ? 'active' : '' }}">
                    <a href="{{ route('etudiant.groupe') }}">
                        <i class="fa-solid fa-users me-2"></i> Mon Groupe
                    </a>
                </li>
                <li class="{{ Route::is('etudiant.sujets*') ? 'active' : '' }}">
                    <a href="{{ route('etudiant.sujets') }}"><i class="bi bi-file-earmark-text"></i> Sujets Disponibles</a>
                </li>
                <li class="{{ Route::is('etudiant.livrables*') ? 'active' : '' }}">
                    <a href="{{ route('etudiant.livrables') }}"><i class="bi bi-file-earmark-check"></i> Livrables</a>
                </li>
                <li class="{{ Route::is('etudiant.messagerie*') ? 'active' : '' }}">
                    <a href="{{ route('etudiant.messagerie') }}"><i class="bi bi-chat-dots"></i> Messagerie</a>
                </li>
                <li class="{{ Route::is('etudiant.calendrier*') ? 'active' : '' }}">
                    <a href="{{ route('etudiant.calendrier') }}"><i class="bi bi-calendar-event"></i> Calendrier</a>
                </li>
                <li class="{{ Route::is('etudiant.notifications*') ? 'active' : '' }}">
                    <a href="{{ route('etudiant.notifications') }}"><i class="bi bi-bell"></i> Notifications</a>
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
        </aside>

        <!-- CONTENU PRINCIPAL -->
        <main class="flex-grow-1 p-4">
            <div class="mb-4">
                <h4 class="fw-bold text-dark mb-1"><i class="bi bi-bell me-2 text-primary"></i>Mes Notifications</h4>
                <p class="text-muted small">Retrouvez tous les messages et consignes importants envoyés par le département.</p>
            </div>

            <div class="card border-0 shadow-sm rounded-3 p-4 bg-white">
                @if(isset($notifications) && $notifications->count() > 0)
                    <div class="d-flex flex-column gap-3">
                        @foreach($notifications as $notif)
                            <div class="p-3 border-start border-4 border-info rounded-3 bg-light d-flex gap-3 align-items-start">
                                <div class="bg-white p-2 rounded-circle shadow-sm text-info">
                                    <i class="bi bi-info-circle-fill fs-4"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="fw-bold text-dark mb-0">{{ $notif->titre ?? 'Notification' }}</h6>
                                        <span class="text-muted small">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ \Carbon\Carbon::parse($notif->created_at)->format('d/m/Y à H:i') }}
                                        </span>
                                    </div>
                                    <p class="text-secondary small mb-0" style="line-height: 1.5;">
                                        {{ $notif->message ?? $notif->contenu }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-bell-slash text-muted mb-2" style="font-size: 40px;"></i>
                        <p class="fw-bold text-dark mb-1">Aucune notification pour le moment</p>
                        <p class="text-muted small mb-0">Toutes les annonces publiées par l'administration apparaîtront ici.</p>
                    </div>
                @endif
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>