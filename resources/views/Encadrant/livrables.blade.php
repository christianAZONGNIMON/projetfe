<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MY-PFE - Livrables Reçus</title>
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --encadrant-blue: #3b82f6;
            --brand-purple: #7a52de;
            --main-bg: #f4f6f9;
        }

        body {
            background-color: var(--main-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Top Navbar */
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

        /* Sidebar */
        .sidebar {
            width: 250px;
            min-height: calc(100vh - 70px);
            background-color: #ffffff;
            border-right: 1px solid #e5e7eb;
        }

        .user-header-blue {
            background-color: var(--encadrant-blue);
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
            background-color: #eff6ff;
            color: var(--encadrant-blue);
            border-left: 4px solid var(--encadrant-blue);
        }

        /* Table Card */
        .card-table {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .table thead th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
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
                <span>{{ Auth::user()->nom ?? (Auth::user()->name ?? 'Encadrant') }}</span>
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
        <!-- MENU LATÉRAL ENCADRANT -->
        <aside class="sidebar">
            <div class="user-header-blue">
                <i class="bi bi-person-badge fs-3"></i>
                <span>Espace Encadrant</span>
            </div>

            <ul class="sidebar-menu">
                <li class="{{ Route::is('Encadrant.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('Encadrant.dashboard') }}"><i class="bi bi-speedometer2"></i> Tableau de Bord</a>
                </li>
                <li class="{{ Route::is('Encadrant.sujets*') ? 'active' : '' }}">
                    <a href="{{ route('Encadrant.sujets') }}"><i class="bi bi-journal-text"></i> Mes Sujets</a>
                </li>
                <li class="{{ Route::is('Encadrant.groupes*') ? 'active' : '' }}">
                    <a href="{{ route('Encadrant.groupes') }}"><i class="bi bi-people"></i> Mes Groupes</a>
                </li>
                <li class="{{ Route::is('encadrant.livrables*') || Route::is('Encadrant.livrables*') ? 'active' : '' }}">
                    <a href="{{ route('Encadrant.livrables') }}"><i class="bi bi-file-earmark-check"></i> Livrables Reçus</a>
                </li>
                <li class="{{ Route::is('Encadrant.messagerie*') ? 'active' : '' }}">
                    <a href="{{ route('Encadrant.messagerie') }}"><i class="bi bi-chat-dots"></i> Messagerie</a>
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><i class="bi bi-file-earmark-check me-2 text-primary"></i>Livrables Reçus</h4>
                    <p class="text-muted small">Consultez et évaluez les documents déposés par vos étudiants.</p>
                </div>
            </div>

            <!-- TABLEAU DES LIVRABLES -->
            <div class="card card-table bg-white overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Groupe / Étudiant</th>
                                <th>Titre du Livrable</th>
                                <th>Date de Dépôt</th>
                                <th>Statut</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($livrables as $livrable)
                                <tr>
                                    <td class="ps-4 fw-semibold text-dark">
                                        {{ $livrable->groupe->nom ?? ($livrable->etudiant->nom ?? 'N/A') }}
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-file-earmark-pdf text-danger fs-5 me-2"></i>
                                            <span>{{ $livrable->titre }}</span>
                                        </div>
                                    </td>
                                    <td class="text-muted small">
                                        {{ $livrable->created_at ? $livrable->created_at->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td>
                                        @if($livrable->statut === 'Valide' || $livrable->statut === 'Validé')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">Validé</span>
                                        @elseif($livrable->statut === 'Rejete' || $livrable->statut === 'Rejeté')
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3">Rejeté</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3">En attente</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                       <a href="{{ asset('storage/' . $livrable->fichier_path) }}" target="_blank" class="btn btn-sm btn-outline-primary me-1">
                                                     <i class="bi bi-download me-1"></i> Télécharger
                                       </a>
                            
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                                        <span>Aucun livrable à corriger pour le moment.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>