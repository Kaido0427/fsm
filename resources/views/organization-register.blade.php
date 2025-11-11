<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription Organisation – FSM 2026</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f7f8fa;
            font-family: 'Poppins', sans-serif;
        }
        .form-section {
            max-width: 900px;
            margin: 80px auto;
            background: #fff;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        h2 {
            color: #b82e24;
            font-weight: 700;
            margin-bottom: 30px;
        }
        label {
            font-weight: 600;
            color: #333;
        }
        .btn-fsm {
            background-color: #b82e24;
            color: #fff;
            font-weight: 600;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-fsm:hover {
            background-color: #8e221b;
            color: #fff;
        }
        .fsm-header {
            background: linear-gradient(to right, #b82e24, #d6452f);
            color: #fff;
            padding: 60px 0;
            text-align: center;
        }
        .fsm-header h1 {
            font-weight: 700;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <section class="fsm-header">
        <div class="container">
            <h1>Inscription des Organisations</h1>
            <p class="lead mb-0">Rejoignez le Forum Social Mondial 2026 et contribuez au changement global.</p>
        </div>
    </section>

    <!-- FORMULAIRE -->
    <section class="form-section">
        <h2 class="text-center mb-4">Formulaire d'inscription</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('org.register.post') }}">
            @csrf

            <div class="row g-4">
                <div class="col-md-6">
                    <label>Nom de l’organisation *</label>
                    <input type="text" name="organization_name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label>Site web</label>
                    <input type="text" name="website" class="form-control">
                </div>
                <div class="col-md-6">
                    <label>Téléphone</label>
                    <input type="text" name="phone" class="form-control">
                </div>
                <div class="col-md-6">
                    <label>Email officiel *</label>
                    <input type="email" name="official_email" class="form-control" required>
                </div>
                <div class="col-12">
                    <label>Adresse officielle</label>
                    <input type="text" name="official_address" class="form-control">
                </div>
                <div class="col-md-6">
                    <label>Personne de contact *</label>
                    <input type="text" name="contact_person" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label>Numéro WhatsApp (Contact) *</label>
                    <input type="text" name="contact_person_number" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label>Email de la personne de contact *</label>
                    <input type="email" name="contact_person_email" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label>Réseau affilié (si existant)</label>
                    <input type="text" name="affiliated_network" class="form-control">
                </div>
                <div class="col-md-6">
                    <label>Pays *</label>
                    <input type="text" name="country" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label>Champ d’action *</label>
                    <input type="text" name="scope" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label>Email de connexion *</label>
                    <input type="email" name="login_email" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label>Mot de passe *</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label>Confirmer le mot de passe *</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
            </div>

            <div class="text-center mt-5">
                <button type="submit" class="btn btn-fsm px-5 py-3">Valider l’inscription</button>
            </div>
        </form>
    </section>

    <footer class="text-center py-4 bg-dark text-light mt-5">
        <small>&copy; {{ date('Y') }} Forum Social Mondial 2026 — Tous droits réservés</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
