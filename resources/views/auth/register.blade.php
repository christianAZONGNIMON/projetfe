<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MYPFE - Inscription Étudiant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .brand-title { color: #7a52de; font-weight: 800; text-align: center; font-size: 38px; margin-bottom: 20px; }
        .register-card { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); max-width: 460px; margin: 0 auto; }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="brand-title">MY-PFE</div>

        <div class="register-card">
            <h5 class="text-center fw-bold mb-4 text-dark">Inscription Étudiant</h5>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small mb-3">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.submit') }}" method="POST" autocomplete="off">
                @csrf

                <!-- Nom et Prénom -->
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold mb-1">Nom et Prénom(s)</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Ex: AZONGNIMON Christian" required autocomplete="off">
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold mb-1">Email </label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nom@etud.eneam.bj" required autocomplete="off">
                </div>

                <!-- Mot de passe -->
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold mb-1">Mot de passe (8 car. min)</label>
                    <div class="input-group">
                        <input type="password" name="password" id="regPassword" class="form-control" style="border-right: none;" required autocomplete="new-password">
                        <button class="btn btn-outline-secondary" type="button" onclick="toggleVisibility('regPassword', this)" style="border-color: #ced4da; border-left: none; background: #fff;">👁️</button>
                    </div>
                </div>

                <!-- Confirmation Mot de passe -->
                <div class="mb-4">
                    <label class="form-label text-muted small fw-bold mb-1">Confirmer le mot de passe</label>
                    <div class="input-group">
                        <input type="password" name="password_confirmation" id="regPasswordConfirm" class="form-control" style="border-right: none;" required autocomplete="new-password">
                        <button class="btn btn-outline-secondary" type="button" onclick="toggleVisibility('regPasswordConfirm', this)" style="border-color: #ced4da; border-left: none; background: #fff;">👁️</button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2">
                    <a href="{{ route('login') }}" class="text-decoration-none text-muted small">Déjà inscrit ?</a>
                    <button type="submit" class="btn btn-dark fw-bold px-4">S'inscrire</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = '🙈';
            } else {
                input.type = 'password';
                btn.textContent = '👁️';
            }
        }
    </script>
</body>
</html>