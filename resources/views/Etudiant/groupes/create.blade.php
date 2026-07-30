<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MY-PFE - Créer un Groupe</title>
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
                <li class="active">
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
                <h4 class="fw-bold text-dark mb-1"><i class="fa-solid fa-users me-2 text-success"></i>Création de Mon Groupe</h4>
                <p class="text-muted small">Configurez votre groupe de travail et choisissez un coéquipier ou un sujet si disponible.</p>
            </div>

            <!-- REGROUPEMENT DES MESSAGES ET ERREURS EN HAUT -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong class="d-block mb-1"><i class="bi bi-x-circle-fill me-2"></i>Veuillez corriger les erreurs suivantes :</strong>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-3 p-4 bg-white">
                        <form action="{{ route('etudiant.groupe.store') }}" method="POST">
                            @csrf

                            <!-- Nom du Groupe -->
                            <div class="mb-3">
                                <label for="nom" class="form-label fw-bold">Nom du Groupe <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('nom') is-invalid @enderror" 
                                       id="nom" 
                                       name="nom" 
                                       placeholder="Ex: Groupe Tech, Binôme A..." 
                                       value="{{ old('nom') }}" 
                                       required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Choix du Coéquipier -->
                            <div class="mb-3">
                                <label for="coequipier_id" class="form-label fw-bold">Sélectionner un Coéquipier (Optionnel)</label>
                                <select class="form-select @error('coequipier_id') is-invalid @enderror" id="coequipier_id" name="coequipier_id">
                                    <option value="" selected>-- Aucun coéquipier pour le moment --</option>
                                    @forelse($etudiantsSansGroupe ?? [] as $etudiant)
                                        <option value="{{ $etudiant->id }}" {{ old('coequipier_id') == $etudiant->id ? 'selected' : '' }}>
                                            {{ $etudiant->nom ?? $etudiant->name }} {{ $etudiant->prenom ?? '' }} ({{ $etudiant->email }})
                                        </option>
                                    @empty
                                    @endforelse
                                </select>
                                <div class="form-text">Seuls les étudiants n'ayant pas encore de groupe apparaissent ici.</div>
                                @error('coequipier_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Choix du Sujet -->
                            <div class="mb-4">
                                <label for="sujet_id" class="form-label fw-bold">Choisir un Sujet (Optionnel)</label>
                                <select class="form-select @error('sujet_id') is-invalid @enderror" id="sujet_id" name="sujet_id">
                                    <option value="" selected>-- Réserver un sujet plus tard --</option>
                                    @forelse($sujetsDisponibles ?? [] as $sujet)
                                        <option value="{{ $sujet->id }}" 
                                                data-encadrant="{{ $sujet->encadrant->nom ?? 'Non défini' }} {{ $sujet->encadrant->prenom ?? '' }}"
                                                {{ old('sujet_id') == $sujet->id ? 'selected' : '' }}>
                                            {{ $sujet->titre }}
                                        </option>
                                    @empty
                                    @endforelse
                                </select>
                                
                                <!-- Affichage dynamique du nom de l'encadrant -->
                                <div id="encadrant-preview" class="mt-2 text-info small d-none">
                                    <i class="bi bi-person-badge me-1"></i>Encadrant du sujet : <strong id="encadrant-nom"></strong>
                                </div>

                                @error('sujet_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('etudiant.dashboard') }}" class="btn btn-light border px-4">Annuler</a>
                                <button type="submit" class="btn btn-success px-4" style="background-color: var(--sidebar-green); border: none;">
                                    <i class="bi bi-check-circle me-1"></i> Créer le groupe
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Panneau d'informations complémentaires -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-3 p-4 bg-white">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-info-circle text-primary me-2"></i>Règles de constitution</h6>
                        <ul class="text-muted small ps-3 mb-0" style="line-height: 1.8;">
                            <li>Un groupe est constitué au maximum de 2 membres.</li>
                            <li>Une fois le groupe créé, votre coéquipier y sera automatiquement rattaché.</li>
                            <li>Si vous associez un sujet, celui-ci passera au statut <strong>occupé</strong> pour les autres utilisateurs.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script pour afficher dynamiquement l'encadrant lors de la sélection du sujet -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sujetSelect = document.getElementById('sujet_id');
            const encadrantPreview = document.getElementById('encadrant-preview');
            const encadrantNom = document.getElementById('encadrant-nom');

            function updateEncadrantDisplay() {
                const selectedOption = sujetSelect.options[sujetSelect.selectedIndex];
                const encadrant = selectedOption.getAttribute('data-encadrant');

                if (encadrant && sujetSelect.value !== "") {
                    encadrantNom.textContent = encadrant;
                    encadrantPreview.classList.remove('d-none');
                } else {
                    encadrantPreview.classList.add('d-none');
                }
            }

            sujetSelect.addEventListener('change', updateEncadrantDisplay);
            updateEncadrantDisplay(); // Pour vérifier au chargement si un sujet est déjà présélectionné
        });
    </script>
</body>
</html>