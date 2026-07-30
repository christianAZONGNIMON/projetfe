<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue sur MY-PFE</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --mypfe-purple: #7a52de;
            --bg-light: #f4f6f9;
        }
        body {
            background-color: var(--bg-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-role {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 15px;
            cursor: pointer;
        }
        .card-role:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
        }
        .icon-box {
            font-size: 45px;
            margin-bottom: 15px;
        }
        .logo-title {
            font-size: 42px;
            font-weight: bold;
            color: var(--mypfe-purple);
            letter-spacing: 2px;
        }
    </style>
</head>
<body>

    <div class="container text-center py-5">
        <div class="logo-title mb-2">MY-PFE</div>
        <p class="text-muted mb-5 fs-5">Plateforme de gestion et de suivi des travaux de fin d'études</p>

        <h3 class="fw-bold mb-4">Sélectionnez votre profil pour continuer</h3>

        <div class="row justify-content-center g-4">
            <!-- Option Étudiant -->
            <div class="col-md-4 col-sm-6">
                <div class="card card-role h-100 shadow-sm p-4">
                    <div class="card-body">
                        <div class="icon-box text-success">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                        <h4 class="card-title fw-bold">Espace Étudiant</h4>
                        <p class="card-text text-muted small">Créez votre groupe, déposez vos livrables et suivez votre PFE.</p>
                        <a href="{{ route('login', ['role' => 'etudiant']) }}" class="btn btn-outline-success w-100 mt-3 rounded-pill fw-semibold">
                            Connexion Étudiant
                        </a>
                    </div>
                </div>
            </div>

            <!-- Option Encadrant -->
            <div class="col-md-4 col-sm-6">
                <div class="card card-role h-100 shadow-sm p-4">
                    <div class="card-body">
                        <div class="icon-box text-primary">
                            <i class="bi bi-person-badge-fill"></i>
                        </div>
                        <h4 class="card-title fw-bold">Espace Encadrant</h4>
                        <p class="card-text text-muted small">Suivez vos groupes, validez les sujets et évaluez les travaux.</p>
                        <a href="{{ route('login', ['role' => 'encadrant']) }}" class="btn btn-outline-primary w-100 mt-3 rounded-pill fw-semibold">
                            Connexion Encadrant
                        </a>
                    </div>
                </div>
            </div>

            <!-- Option Chef de département / Admin -->
            <div class="col-md-4 col-sm-6">
                <div class="card card-role h-100 shadow-sm p-4">
                    <div class="card-body">
                        <div class="icon-box" style="color: var(--mypfe-purple);">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <h4 class="card-title fw-bold">Administration</h4>
                        <p class="card-text text-muted small">Gérez les affectations, les soutenances et la plateforme.</p>
                        <a href="{{ route('login', ['role' => 'admin']) }}" class="btn btn-outline-dark w-100 mt-3 rounded-pill fw-semibold">
                            Connexion Admin
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>