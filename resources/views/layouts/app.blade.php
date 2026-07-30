<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MYPFE - ENEAM')</title>
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 250px;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
        }

        .sidebar-user-card {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            color: white;
            padding: 15px;
            border-radius: 12px;
            margin: 0 15px 20px 15px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-user-card.chef {
            background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%);
        }

        .sidebar-menu {
            list-style: none;
            padding: 0 10px;
            margin: 0;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: #64748b;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background-color: #f1f5f9;
            color: #4f46e5;
            font-weight: 600;
        }

        .main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .top-header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <!-- SIDEBAR LATÉRALE -->
    <aside class="sidebar">
        <!-- Logo MYPFE -->
        <div class="sidebar-header">
            <h3 class="fw-bold m-0" style="color: #0e45dd; letter-spacing: 1px;">MY-PFE</h3>
        </div>

        <!-- Profil d'en-tête selon le rôle -->
        <div class="sidebar-user-card {{ Request::is('chef*') || Request::is('chef departement*') ? 'chef' : '' }}">
            <div class="bg-white text-dark rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                <i class="bi bi-person-fill fs-5"></i>
            </div>
            <div>
                <span class="fw-bold small">
                    {{ Request::is('chef*') || Request::is('chef departement*') ? 'Chef Département' : 'Enseignant / Encadrant' }}
                </span>
            </div>
        </div>

        <!-- Menu de Navigation Dynamique -->
        <ul class="sidebar-menu">
            @if(Request::is('chef*') || Request::is('chef departement*'))
                <!-- Menu Chef de Département -->
                <li>
                    <a href="{{ route('chef departement.dashboard') }}" class="{{ Route::is('chef departement.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Tableau de Bord
                    </a>
                </li>
                <li>
                    <a href="{{ route('chef departement.sujets.index') }}" class="{{ Route::is('chef departement.sujets*') ? 'active' : '' }}">
                        <i class="bi bi-journal-text"></i> Sujets
                    </a>
                </li>
                <li>
                    <a href="{{ route('chef departement.enseignants.index') }}" class="{{ Route::is('chef departement.enseignants*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> Enseignants
                    </a>
                </li>
                <li>
                    <a href="{{ route('chef departement.groupes.index') }}" class="{{ Route::is('chef departement.groupes*') ? 'active' : '' }}">
                        <i class="bi bi-person-lines-fill"></i> Groupes
                    </a>
                </li>
                <li>
                    <a href="{{ route('chef departement.calendrier.index') }}" class="{{ Route::is('chef departement.calendrier*') ? 'active' : '' }}">
                        <i class="bi bi-calendar3"></i> Calendrier
                    </a>
                </li>
                <li>
                    <a href="{{ route('chef departement.notifications.index') }}" class="{{ Route::is('chef departement.notifications*') ? 'active' : '' }}">
                        <i class="bi bi-bell"></i> Notifications
                    </a>
                </li>
               
            @else
                <!-- Menu Enseignant / Encadrant (Routes Corrigées) -->
                <li>
                    <a href="{{ route('Encadrant.dashboard') }}" class="{{ Route::is('Encadrant.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Tableau de Bord
                    </a>
                </li>
                <li>
                    <a href="{{ route('Encadrant.sujets') }}" class="{{ Route::is('Encadrant.sujets*') ? 'active' : '' }}">
                        <i class="bi bi-journal-text"></i> Mes Sujets
                    </a>
                </li>
                <li>
                    <a href="{{ route('Encadrant.groupes') }}" class="{{ Route::is('Encadrant.groupes*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> Mes Groupes
                    </a>
                </li>
                <li>
                    <a href="{{ route('Encadrant.calendrier') }}" class="{{ Route::is('Encadrant.calendrier*') ? 'active' : '' }}">
                        <i class="bi bi-calendar3"></i> Calendrier
                    </a>
                </li>
                <li>
                    <a href="{{ route('Encadrant.notifications') }}" class="{{ Route::is('Encadrant.notifications*') ? 'active' : '' }}">
                        <i class="bi bi-bell"></i> Notifications
                    </a>
                </li>
                 
                <li>
                    <a href="{{ route('Encadrant.livrables') }}" class="{{ Route::is('Encadrant.livrables*') ? 'active' : '' }}">
                        <i class="bi bi-folder-check"></i> Livrables
                    </a>
                </li>
            @endif
        </ul>
    </aside>

    <!-- CONTENU PRINCIPAL -->
    <div class="main-content">
        <!-- En-tête supérieur -->
        <header class="top-header">
            <div></div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-secondary small">
                    Connecté en tant que : <strong>{{ Auth::user()->name ?? (Request::is('chef*') || Request::is('chef departement*') ? 'Chef de Département' : 'Encadrant') }}</strong>
                </span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">Déconnexion</button>
                </form>
            </div>
        </header>

        <!-- Contenu dynamique de tes vues Blade -->
        <main class="p-4">
            @yield('content')
        </main>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>