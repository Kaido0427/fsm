<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FSM 2026 – Forum Social Mondial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Section Hero */
        .hero {
            background: url('{{ asset('logofsm2026.jpeg') }}') no-repeat center center/cover;
            color: white;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
            background-attachment: fixed;
        }

        .hero-overlay {
            background: rgba(0, 0, 0, 0.55);
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .section-title {
            font-weight: 700;
            color: #b82e24;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .btn-fsm {
            background-color: #b82e24;
            color: #fff;
            font-weight: 600;
        }

        .btn-fsm:hover {
            background-color: #8e221b;
            color: #fff;
        }

        footer {
            background-color: #111;
            color: #ddd;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-uppercase" href="#">FSM 2026</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="#">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">À propos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#themes">Thèmes</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('org.register') }}">Inscription</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero position-relative">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <h1 class="display-3 fw-bold">Forum Social Mondial 2026</h1>
            <p class="lead mb-4">Construisons ensemble un avenir juste, durable et solidaire.</p>
            <a href="{{ route('org.register') }}" class="btn btn-fsm btn-lg px-5">Inscrire une organisation</a>
        </div>
    </section>

    <!-- À PROPOS -->
    <section id="about" class="py-5">
        <div class="container text-center">
            <h2 class="section-title mb-4">À propos du FSM</h2>
            <p class="lead">Le Forum Social Mondial (FSM) est un espace de convergence, de réflexion et d’action des
                mouvements sociaux et des citoyens du monde entier pour un futur basé sur la justice, la solidarité et
                la démocratie participative.</p>
        </div>
    </section>

    <!-- THÈMES -->
 <section id="themes" class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold" style="color:#b82e24;">Thèmes principaux du FSM 2026</h2>
        <div class="row g-4">
            <!-- Thème 1 -->
            <div class="col-md-4 text-center">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <img src="https://cdn-icons-png.flaticon.com/512/2936/2936734.png" width="80" class="mb-3 mx-auto" alt="Égalité">
                    <h5 class="fw-bold">Égalité & Droits humains</h5>
                    <p>Promouvoir la dignité, la justice sociale et les droits fondamentaux pour tous les peuples du monde.</p>
                </div>
            </div>

            <!-- Thème 2 -->
            <div class="col-md-4 text-center">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <img src="https://cdn-icons-png.flaticon.com/512/189/189001.png" width="80" class="mb-3 mx-auto" alt="Justice climatique">
                    <h5 class="fw-bold">Justice climatique & Transition écologique</h5>
                    <p>Agir collectivement pour une planète durable et une économie respectueuse de la nature et des générations futures.</p>
                </div>
            </div>

            <!-- Thème 3 -->
            <div class="col-md-4 text-center">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <img src="https://cdn-icons-png.flaticon.com/512/4760/4760893.png" width="80" class="mb-3 mx-auto" alt="Solidarité mondiale">
                    <h5 class="fw-bold">Solidarité mondiale & Paix</h5>
                    <p>Renforcer les liens entre les mouvements sociaux et promouvoir la paix, la coopération et la compréhension entre les peuples.</p>
                </div>
            </div>
        </div>

        <!-- Ligne 2 -->
        <div class="row g-4 mt-3">
            <div class="col-md-4 text-center">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <img src="https://cdn-icons-png.flaticon.com/512/1995/1995574.png" width="80" class="mb-3 mx-auto" alt="Diversité culturelle">
                    <h5 class="fw-bold">Diversité culturelle & Inclusion</h5>
                    <p>Valoriser la richesse des cultures et encourager le dialogue interculturel comme pilier d’un monde plus juste.</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <img src="https://cdn-icons-png.flaticon.com/512/1077/1077012.png" width="80" class="mb-3 mx-auto" alt="Économie solidaire">
                    <h5 class="fw-bold">Économie solidaire & Alternatives</h5>
                    <p>Promouvoir des modèles économiques équitables, durables et centrés sur l’humain, non sur le profit.</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <img src="https://cdn-icons-png.flaticon.com/512/1946/1946488.png" width="80" class="mb-3 mx-auto" alt="Démocratie participative">
                    <h5 class="fw-bold">Démocratie participative</h5>
                    <p>Encourager la participation citoyenne et les pratiques démocratiques à tous les niveaux de la société.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Animation douce au survol -->
<style>
#themes .card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
#themes .card:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}
</style>


    <!-- APPEL À ACTION -->
    <section class="py-5 text-center bg-danger text-white">
        <div class="container">
            <h2 class="fw-bold mb-4">Rejoignez le mouvement du FSM 2026</h2>
            <p class="lead mb-4">Inscrivez votre organisation et prenez part à la construction d’un avenir plus
                équitable.</p>
            <a href="{{ route('org.register') }}" class="btn btn-light btn-lg fw-bold px-5">S'inscrire maintenant</a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="py-4 text-center">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} Forum Social Mondial 2026 – Tous droits réservés</p>
            <small>Contact : <a href="mailto:contact@fsm2026.org"
                    class="text-light text-decoration-underline">contact@fsm2026.org</a></small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>