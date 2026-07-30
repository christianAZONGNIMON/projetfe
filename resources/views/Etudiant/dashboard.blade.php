<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MYPFE - Tableau de Bord Étudiant</title>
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

        .dashboard-card {
            background: #ffffff;
            border-radius: 10px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            padding: 20px;
            height: 100%;
        }

        .card-title-custom {
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 15px;
        }

        .badge-event {
            background-color: #dbeafe;
            color: #2563eb;
            font-size: 12px;
            padding: 4px 8px;
            border-radius: 12px;
        }

        .empty-subject-box {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 30px 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }

        .notif-item {
            border-left: 3px solid #7a52de;
            background-color: #f8f9fa;
            border-radius: 4px;
            padding: 8px 12px;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>

    <!-- TOP NAVBAR -->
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
        <!-- SIDEBAR ÉTUDIANT -->
        <aside class="sidebar">
            <div class="user-header-green">
                <i class="bi bi-person-circle fs-3"></i>
                <span>Espace Étudiant</span>
            </div>

            <!-- MENU AJOUTÉ ICI -->
            <ul class="sidebar-menu">
                <li class="{{ Route::is('etudiant.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('etudiant.dashboard') }}"><i class="bi bi-speedometer2"></i> Tableau de Bord</a>
                </li>
                <li class="{{ Route::is('etudiant.groupe*') ? 'active' : '' }}">
                    <a href="{{ route('etudiant.groupe') }}"><i class="fa-solid fa-users"></i> Mon Groupe</a>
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

        <!-- MAIN CONTENT -->
        <main class="flex-grow-1 p-4">
            
            <div class="row g-4 mb-4">
                
                <!-- PROCHAIN ÉVÉNEMENT -->
                <div class="col-md-4">
                    <div class="dashboard-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="card-title-custom mb-0">Prochain événement</span>
                            @if(isset($prochainEvenement))
                                <span class="badge-event">{{ $prochainEvenement->delai }}</span>
                            @endif
                        </div>

                        @if(isset($prochainEvenement))
                            <p class="fw-bold mb-1" style="font-size: 14px;">{{ $prochainEvenement->titre }}</p>
                            <p class="text-muted small mb-0">{{ $prochainEvenement->date_formatted }}</p>
                            <p class="text-muted small">{{ $prochainEvenement->description }}</p>
                        @else
                            <p class="text-muted small my-3">Aucun événement à venir.</p>
                        @endif
                    </div>
                </div>

                <!-- ACTIVITÉ LIVRABLES -->
                <div class="col-md-4">
                    <div class="dashboard-card">
                        <h6 class="card-title-custom">Activité Livrables</h6>
                        @if(isset($livrables) && $livrables->count() > 0)
                            <ul class="list-unstyled mb-0 small">
                                @foreach($livrables as $livrable)
                                    <li class="mb-2">📌 {{ $livrable->titre }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted small">Aucune activité récente.</p>
                        @endif
                    </div>
                </div>

                <!-- NOTIFICATIONS -->
                <div class="col-md-4">
                    <div class="dashboard-card">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title-custom mb-0">Notifications</h6>
                            <span class="badge bg-primary rounded-pill">{{ isset($notifications) ? $notifications->count() : 0 }}</span>
                        </div>
                        
                        @if(isset($notifications) && $notifications->count() > 0)
                            <div class="pe-1" style="max-height: 200px; overflow-y: auto;">
                                @foreach($notifications as $notification)
                                    <div class="notif-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <strong class="text-dark small d-block mb-1">
                                                {{ $notification->titre ?? 'Annonce' }}
                                            </strong>
                                            <small class="text-muted ms-1" style="font-size: 10px;">
                                                {{ \Carbon\Carbon::parse($notification->date_envoi ?? $notification->created_at)->format('d/m H:i') }}
                                            </small>
                                        </div>
                                        <p class="mb-0 text-secondary small" style="line-height: 1.3;">
                                            {{ $notification->message }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted small my-3">Aucune notification disponible.</p>
                        @endif
                    </div>
                </div>

            </div>

            <!-- SUJET DE L'ÉTUDIANT -->
            <div class="row">
                <div class="col-md-7">
                    <div class="empty-subject-box">
                        <h6 class="card-title-custom text-start mb-4">Votre Sujet</h6>
                        
                        @php
                            $sujetAttribue = Auth::user()->groupe?->sujet ?? $sujet ?? null;
                        @endphp

                        @if($sujetAttribue)
                            <div class="p-3 border rounded bg-light">
                                <h5 class="fw-bold text-success">{{ $sujetAttribue->titre }}</h5>
                                <p class="text-muted small mb-0">{{ $sujetAttribue->description }}</p>
                            </div>
                        @else
                            <div class="text-center py-3">
                                <i class="bi bi-file-earmark-text text-muted" style="font-size: 40px;"></i>
                                <p class="fw-bold mb-1 mt-2">Aucun sujet</p>
                                <p class="text-muted small mb-2">Vous n'avez pas encore de sujet assigné.</p>
                                <a href="{{ route('etudiant.sujets') }}" class="btn btn-primary px-4 py-2 mt-2" style="border-radius: 8px; font-weight: 500;">
                                    Voir les sujets disponibles
                                </a>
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