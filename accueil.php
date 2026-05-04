<?php
/**
 * Page d'accueil publique - LaboPro
 * Gestion Informatisée de Laboratoire d'Analyses Médicales
 */
require_once __DIR__ . '/includes/functions.php';

// Si déjà connecté, rediriger vers le dashboard
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaboPro — Gestion de Laboratoire Médical</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --teal:    #0e9688;
            --teal-dk: #00796b;
            --white:   #ffffff;
            --glass:   rgba(255,255,255,0.10);
            --glass-border: rgba(255,255,255,0.22);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        /* ── HERO ── */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background:
                linear-gradient(
                    135deg,
                    rgba(0,30,30,0.72) 0%,
                    rgba(14,150,136,0.55) 55%,
                    rgba(0,20,20,0.80) 100%
                ),
                url('assets/hero-bg.png') center center / cover no-repeat;
            font-family: 'DM Sans', sans-serif;
            overflow: hidden;
        }

        /* animated teal glow blob */
        .hero::before {
            content: '';
            position: absolute;
            width: 650px; height: 650px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(14,150,136,0.30) 0%, transparent 70%);
            top: -120px; right: -100px;
            animation: blobPulse 8s ease-in-out infinite;
            pointer-events: none;
        }
        .hero::after {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(14,150,136,0.18) 0%, transparent 70%);
            bottom: -80px; left: -80px;
            animation: blobPulse 11s ease-in-out infinite reverse;
            pointer-events: none;
        }
        @keyframes blobPulse {
            0%,100% { transform: scale(1); opacity: .8; }
            50%      { transform: scale(1.15); opacity: 1; }
        }

        /* ── NAVBAR ── */
        .lp-nav {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.6rem 3rem;
        }
        .lp-brand {
            display: flex;
            align-items: center;
            gap: .7rem;
            text-decoration: none;
        }
        .lp-brand-icon {
            width: 44px; height: 44px;
            background: var(--teal);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            color: #fff;
            box-shadow: 0 4px 16px rgba(14,150,136,0.45);
        }
        .lp-brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.55rem;
            color: #fff;
            letter-spacing: .03em;
        }
        .lp-nav-links {
            display: flex;
            gap: .8rem;
        }
        .btn-glass {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            color: #fff;
            padding: .5rem 1.4rem;
            border-radius: 50px;
            font-size: .9rem;
            font-weight: 500;
            text-decoration: none;
            backdrop-filter: blur(8px);
            transition: all .25s ease;
        }
        .btn-glass:hover {
            background: rgba(255,255,255,0.20);
            color: #fff;
            transform: translateY(-1px);
        }
        .btn-teal {
            background: var(--teal);
            border: 1px solid var(--teal);
            color: #fff;
            padding: .5rem 1.5rem;
            border-radius: 50px;
            font-size: .9rem;
            font-weight: 500;
            text-decoration: none;
            transition: all .25s ease;
            box-shadow: 0 4px 14px rgba(14,150,136,0.50);
        }
        .btn-teal:hover {
            background: var(--teal-dk);
            border-color: var(--teal-dk);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(14,150,136,0.60);
        }

        /* ── MAIN CONTENT ── */
        .hero-body {
            flex: 1;
            position: relative;
            z-index: 5;
            display: flex;
            align-items: center;
            padding: 2rem 3rem 4rem;
        }
        .hero-content {
            max-width: 660px;
            animation: fadeUp .9s ease both;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .badge-pill {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: rgba(14,150,136,0.25);
            border: 1px solid rgba(14,150,136,0.55);
            color: #5eead4;
            font-size: .78rem;
            font-weight: 500;
            padding: .3rem .9rem;
            border-radius: 50px;
            letter-spacing: .06em;
            text-transform: uppercase;
            margin-bottom: 1.4rem;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.4rem, 5vw, 3.6rem);
            color: #fff;
            line-height: 1.18;
            margin-bottom: 1.4rem;
        }
        .hero-title em {
            font-style: normal;
            color: #5eead4;
        }

        .hero-desc {
            font-size: 1.07rem;
            color: rgba(255,255,255,0.80);
            line-height: 1.75;
            max-width: 540px;
            margin-bottom: 2.4rem;
        }

        .hero-cta {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .btn-cta-primary {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            background: var(--teal);
            color: #fff;
            border: none;
            padding: .85rem 2rem;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            box-shadow: 0 6px 24px rgba(14,150,136,0.55);
            transition: all .25s ease;
        }
        .btn-cta-primary:hover {
            background: var(--teal-dk);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(14,150,136,0.65);
        }
        .btn-cta-outline {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            background: transparent;
            color: #fff;
            border: 2px solid rgba(255,255,255,0.45);
            padding: .85rem 2rem;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            backdrop-filter: blur(6px);
            transition: all .25s ease;
        }
        .btn-cta-outline:hover {
            border-color: rgba(255,255,255,0.80);
            background: rgba(255,255,255,0.10);
            color: #fff;
            transform: translateY(-2px);
        }

        /* ── STATS STRIP ── */
        .stats-strip {
            position: relative;
            z-index: 5;
            display: flex;
            gap: 0;
            border-top: 1px solid rgba(255,255,255,0.12);
            background: rgba(0,0,0,0.30);
            backdrop-filter: blur(12px);
        }
        .stat-item {
            flex: 1;
            text-align: center;
            padding: 1.4rem 1rem;
            border-right: 1px solid rgba(255,255,255,0.10);
            animation: fadeUp .9s ease both;
        }
        .stat-item:last-child { border-right: none; }
        .stat-item:nth-child(2) { animation-delay: .1s; }
        .stat-item:nth-child(3) { animation-delay: .2s; }
        .stat-item:nth-child(4) { animation-delay: .3s; }
        .stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 1.9rem;
            color: #5eead4;
            display: block;
        }
        .stat-label {
            font-size: .78rem;
            color: rgba(255,255,255,0.60);
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        /* ── ROLES CARD STRIP ── */
        .roles-section {
            position: relative;
            z-index: 5;
            padding: 3rem 3rem 3.5rem;
            background: rgba(0,0,0,0.18);
        }
        .roles-title {
            font-family: 'Playfair Display', serif;
            color: rgba(255,255,255,0.70);
            font-size: 1rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
        }
        .roles-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
        }
        .role-card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 14px;
            padding: 1.2rem 1rem;
            text-align: center;
            backdrop-filter: blur(10px);
            transition: all .25s ease;
        }
        .role-card:hover {
            background: rgba(14,150,136,0.18);
            border-color: rgba(14,150,136,0.50);
            transform: translateY(-3px);
        }
        .role-icon {
            font-size: 1.6rem;
            color: #5eead4;
            margin-bottom: .5rem;
            display: block;
        }
        .role-name {
            font-size: .88rem;
            color: #fff;
            font-weight: 500;
        }

        /* ── FOOTER ── */
        .lp-footer {
            position: relative;
            z-index: 5;
            text-align: center;
            padding: 1rem;
            font-size: .78rem;
            color: rgba(255,255,255,0.35);
            border-top: 1px solid rgba(255,255,255,0.08);
            background: rgba(0,0,0,0.20);
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .lp-nav { padding: 1rem 1.2rem; }
            .hero-body { padding: 2rem 1.2rem 3rem; }
            .roles-section { padding: 2rem 1.2rem 2.5rem; }
            .roles-grid { grid-template-columns: repeat(2, 1fr); }
            .stats-strip { flex-wrap: wrap; }
            .stat-item { flex: 50%; border-bottom: 1px solid rgba(255,255,255,0.08); }
        }
    </style>
</head>
<body>
<section class="hero">

    <!-- NAVBAR -->
    <nav class="lp-nav">
        <a href="accueil.php" class="lp-brand">
            <div class="lp-brand-icon"><i class="bi bi-heart-pulse-fill"></i></div>
            <span class="lp-brand-name">LaboPro</span>
        </a>
        <div class="lp-nav-links">
            <a href="inscription.php" class="btn-glass">
                <i class="bi bi-person-plus me-1"></i>S'inscrire
            </a>
            <a href="login.php" class="btn-teal">
                <i class="bi bi-box-arrow-in-right me-1"></i>Se connecter
            </a>
        </div>
    </nav>

    <!-- HERO BODY -->
    <div class="hero-body">
        <div class="hero-content">
            <div class="badge-pill">
                <i class="bi bi-shield-check"></i> Plateforme médicale certifiée
            </div>

            <h1 class="hero-title">
                La gestion de votre<br>
                <em>laboratoire d'analyses</em><br>
                réinventée
            </h1>

            <p class="hero-desc">
                LaboPro est une application web complète dédiée à la gestion informatisée des laboratoires
                d'analyses médicales. Elle centralise en un seul espace sécurisé la prise en charge des patients,
                le suivi des prélèvements, la saisie des résultats et la consultation en ligne — pour des soins
                plus rapides, plus fiables et mieux coordonnés.
            </p>

            <div class="hero-cta">
                <a href="inscription.php" class="btn-cta-primary">
                    <i class="bi bi-person-plus-fill"></i>
                    Créer mon compte patient
                </a>
                <a href="login.php" class="btn-cta-outline">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Se connecter
                </a>
            </div>
        </div>
    </div>

    <!-- STATS STRIP -->
    <div class="stats-strip">
        <div class="stat-item">
            <span class="stat-num">4</span>
            <span class="stat-label">Profils utilisateurs</span>
        </div>
        <div class="stat-item">
            <span class="stat-num">100%</span>
            <span class="stat-label">En ligne & sécurisé</span>
        </div>
        <div class="stat-item">
            <span class="stat-num">24/7</span>
            <span class="stat-label">Accès aux résultats</span>
        </div>
        <div class="stat-item">
            <span class="stat-num">∞</span>
            <span class="stat-label">Analyses traçables</span>
        </div>
    </div>

    <!-- ROLES SECTION -->
    <div class="roles-section">
        <p class="roles-title">Conçu pour tous les acteurs du laboratoire</p>
        <div class="roles-grid">
            <div class="role-card">
                <i class="bi bi-shield-lock-fill role-icon"></i>
                <span class="role-name">Administrateur</span>
            </div>
            <div class="role-card">
                <i class="bi bi-person-badge-fill role-icon"></i>
                <span class="role-name">Réceptionniste</span>
            </div>
            <div class="role-card">
                <i class="bi bi-eyedropper role-icon"></i>
                <span class="role-name">Technicien</span>
            </div>
            <div class="role-card">
                <i class="bi bi-person-heart role-icon"></i>
                <span class="role-name">Patient</span>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="lp-footer">
        &copy; <?= date('Y') ?> LaboPro — Gestion Informatisée de Laboratoire d'Analyses Médicales
    </footer>

</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
