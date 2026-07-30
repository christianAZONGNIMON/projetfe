<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MYPFE - Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --mypfe-purple: #7a52de;
            --dark-btn: #1e293b;
        }
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            max-width: 450px;
            margin: 60px auto;
        }
        .brand-title {
            color: var(--mypfe-purple);
            font-weight: bold;
            font-size: 42px;
            letter-spacing: 2px;
            text-align: center;
            margin-bottom: 25px;
        }
        .card-login {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 30px;
            background: #ffffff;
        }
        .form-label {
            color: #555;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .form-control {
            border: 1px solid #ced4da;
            border-radius: 6px;
            padding: 10px 12px;
        }
        .form-control:focus {
            border-color: var(--mypfe-purple);
            box-shadow: 0 0 0 0.25rem rgba(122, 82, 222, 0.25);
        }
        .btn-login {
            background-color: var(--dark-btn);
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            padding: 10px 20px;
            text-transform: uppercase;
            font-size: 14px;
        }
        .btn-login:hover {
            background-color: #0f172a;
            color: white;
        }
        .forgot-link {
            color: #6b7280;
            text-decoration: underline;
            font-size: 14px;
        }
        .forgot-link:hover {
            color: var(--mypfe-purple);
        }
    </style>
</head>
<body>

    <div class="container login-container">
        <div class="brand-title">MY-PFE</div>

        <!-- Notification de Succès d'Inscription -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card-login">
            <form method="POST" action="{{ route('login.submit') }}" autocomplete="off">
                @csrf

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small mb-3">
                        Identifiants incorrects.
                    </div>
                @endif

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" placeholder="votre@email.com" required autofocus autocomplete="off">
                </div>

                <!-- Mot de passe -->
                <div class="mb-4">
                    <label for="password" class="form-label">Mot de passe</label>
                    <div class="input-group">
                        <input type="password" name="password" id="loginPassword" class="form-control" style="border-right: none;" required autocomplete="new-password">
                        <button class="btn btn-outline-secondary" type="button" id="toggleLoginPassword" style="border-color: #ced4da; border-left: none; background-color: #fff;">
                            <span id="eyeIcon">👁️</span>
                        </button>
                    </div>
                </div>

                <div class="mb-4 form-check d-flex align-items-center">
                    <input type="checkbox" name="remember" id="remember" class="form-check-input me-2">
                    <label class="form-check-label text-muted small" for="remember">Se souvenir de moi</label>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="#" class="forgot-link">Mot de passe oublié?</a>
                    <button type="submit" class="btn btn-login">Se connecter</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toggleLoginPassword = document.querySelector('#toggleLoginPassword');
        const loginPassword = document.querySelector('#loginPassword');
        const eyeIcon = document.querySelector('#eyeIcon');

        toggleLoginPassword.addEventListener('click', function () {
            if (loginPassword.type === 'password') {
                loginPassword.type = 'text';
                eyeIcon.textContent = '🙈';
            } else {
                loginPassword.type = 'password';
                eyeIcon.textContent = '👁️';
            }
        });
    </script>

</body>
</html>