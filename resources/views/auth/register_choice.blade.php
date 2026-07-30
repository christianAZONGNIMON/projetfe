<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MYPFE - Accès aux Espaces</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { 
            background-color: #f8f9fa; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        .navbar-custom { 
            background-color: #7a52de; 
            color: white; 
        }
        .role-card { 
            background: white; 
            border-radius: 15px; 
            padding: 30px 20px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
            text-align: center; 
            position: relative; 
            margin-top: 40px; 
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .role-icon { 
            width: 80px; 
            height: 80px; 
            background-color: #7a52de; 
            color: white; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 32px; 
            margin: -70px auto 20px auto; 
            border: 4px solid white; 
        }
        .btn-custom { 
            background-color: #7a52de; 
            color: white; 
            font-weight: 600; 
            border-radius: 8px; 
            text-decoration: none;
            display: inline-block;
            padding: 10px 0;
            transition: all 0.3s ease;
        }
        .btn-custom:hover { 
            background-color: #5e3bb3; 
            color: white; 
        }
        .btn-outline-custom { 
            border: 1.5px solid #7a52de; 
            color: #7a52de; 
            font-weight: 600; 
            border-radius: 8px; 
            text-decoration: none;
            display: inline-block;
            padding: 10px 0;
            transition: all 0.3s ease;
        }
        .btn-outline-custom:hover { 
            background-color: #7a52de; 
            color: white; 
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom px-4 py-3">
        <span class="navbar-brand text-white fw-bold fs-3">MY-PFE</span>
        <div class="ms-auto">
            <a href="{{ route('login') }}" class="btn btn-info text-white fw-bold px-4">Se connecter</a>
        </div>
    </nav>

    <!-- Cartes des Rôles -->
    <div class="container my-5 py-4">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Bienvenue sur la plateforme MY-PFE</h2>
            <p class="text-muted">Choisissez votre profil pour accéder à votre espace d'authentification</p>
        </div>

        <div class="row g-4 justify-content-center">
            
            <!-- Carte Étudiant -->
            <div class="col-md-4">
                <div class="role-card">
                    <div>
                        <div class="role-icon">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        <h4 class="fw-bold">Étudiant</h4>
                        <p class="text-muted small">Créez votre compte étudiant pour soumettre vos sujets et suivre l'avancement de votre mémoire.</p>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('register.form') }}" class="btn-custom w-100 mb-2">Créer un compte</a>
                        <a href="{{ route('login') }}" class="btn-outline-custom w-100">Se connecter</a>
                    </div>
                </div>
            </div>

            <!-- Carte Enseignant -->
            <div class="col-md-4">
                <div class="role-card">
                    <div>
                        <div class="role-icon">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                        <h4 class="fw-bold">Enseignant / Encadrant</h4>
                        <p class="text-muted small">Votre compte est créé par l'administration. Utilisez vos identifiants fournis pour vous connecter.</p>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('login') }}" class="btn-custom w-100">Se connecter</a>
                    </div>
                </div>
            </div>

            <!-- Carte Chef de département -->
            <div class="col-md-4">
                <div class="role-card">
                    <div>
                        <div class="role-icon">
                            <i class="fa-solid fa-user-gear"></i>
                        </div>
                        <h4 class="fw-bold">Chef de département</h4>
                        <p class="text-muted small">Accédez au panneau de gestion du département pour superviser les enseignants et les travaux.</p>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('login') }}" class="btn-custom w-100">Se connecter</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>