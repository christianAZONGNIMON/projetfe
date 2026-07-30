<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MY-PFE - Livrables</title>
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

        .card-custom {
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
                <h4 class="fw-bold text-dark mb-1"><i class="bi bi-file-earmark-check me-2 text-success"></i>Dépôt de Livrables</h4>
                <p class="text-muted small">Soumettez vos rapports et livrables à votre encadrant.</p>
            </div>

            <!-- GESTION DES MESSAGES DE RETOUR ET ERREURS -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Formulaire de dépôt -->
            <div class="card card-custom shadow-sm mb-4">
                <div class="card-body p-4">
                    <form action="{{ route('etudiant.livrables.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Titre du livrable</label>
                                <input type="text" name="titre" class="form-control" value="{{ old('titre') }}" placeholder="ex: Rapport d'avancement 1" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Fichier (PDF, DOCX, ZIP, RAR)</label>
                                <input type="file" name="fichier" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Description / Remarques</label>
                                <textarea name="description" class="form-control" rows="2" placeholder="Ajoutez un message ou des explications...">{{ old('description') }}</textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success mt-3 px-4 fw-medium">
                            <i class="bi bi-upload me-1"></i> Soumettre le livrable
                        </button>
                    </form>
                </div>
            </div>

            <!-- Liste des livrables -->
            <div class="card card-custom shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Titre</th>
                                    <th>Description</th>
                                    <th>Statut</th>
                                    <th>Commentaire de l'encadrant</th>
                                    <th class="text-end pe-3">Fichier</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($livrables as $livrable)
                                    <tr>
                                        <td class="ps-3 fw-semibold text-dark">{{ $livrable->titre }}</td>
                                        <td class="small text-muted">{{ Str::limit($livrable->description ?? 'Aucune description', 40) }}</td>
                                        <td>
                                            @if($livrable->statut == 'valide' || $livrable->statut == 'validé')
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">Validé</span>
                                            @elseif($livrable->statut == 'refuse' || $livrable->statut == 'refusé')
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Refusé</span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Déposé</span>
                                            @endif
                                        </td>
                                        <td class="small text-muted">{{ $livrable->commentaire_encadrant ?? 'Aucun commentaire' }}</td>
                                        <td class="text-end pe-3">
                                            <a href="{{ route('livrables.download', $livrable->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-download me-1"></i> Télécharger
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Aucun livrable déposé pour le moment.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>