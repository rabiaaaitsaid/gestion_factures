<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Factures - Accueil</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .hero-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }
        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }
        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-bottom: 20px;
        }
        .icon-purple {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .icon-green {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
        }
        .icon-orange {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        .icon-blue {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }
        .btn-custom {
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        .stats-section {
            background: white;
            padding: 60px 0;
            margin-top: -50px;
            position: relative;
            z-index: 10;
            border-radius: 30px;
            margin-left: 20px;
            margin-right: 20px;
        }
        .stat-item {
            text-align: center;
            padding: 20px;
        }
        .stat-number {
            font-size: 48px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .stat-label {
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .image-showcase {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            margin: 40px 0;
        }
        .image-showcase img {
            width: 100%;
            height: auto;
            transition: transform 0.5s ease;
        }
        .image-showcase:hover img {
            transform: scale(1.1);
        }
        .floating-card {
            position: absolute;
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .footer-section {
            background: #1a1a2e;
            color: white;
            padding: 40px 0;
            margin-top: 80px;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-3 text-white mb-4 fw-bold">
                        Gérez vos <span class="text-warning">Factures</span> <br>
                        Plus Facilement
                    </h1>
                    <p class="lead text-white-50 mb-5">
                        Une solution moderne et intuitive pour créer, suivre et gérer vos factures professionnelles. 
                        Gain de temps garanti !
                    </p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('invoices.index') }}" class="btn btn-warning btn-custom">
                            <i class="fas fa-file-invoice me-2"></i> Voir les Factures
                        </a>
                        <a href="{{ route('invoices.create') }}" class="btn btn-light btn-custom">
                            <i class="fas fa-plus me-2"></i> Nouvelle Facture
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="position-relative">
                        <!-- Image principale avec effet -->
                        <div class="image-showcase">
                            <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=800&q=80" 
                                 alt="Gestion des factures" 
                                 class="img-fluid">
                        </div>
                        <!-- Cartes flottantes animées -->
                        <div class="floating-card" style="top: 10%; right: -10%;">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span class="fw-bold">Paiement reçu</span>
                        </div>
                        <div class="floating-card" style="bottom: 20%; left: -5%; animation-delay: 1s;">
                            <i class="fas fa-chart-line text-primary me-2"></i>
                            <span class="fw-bold">+35% ce mois</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Factures créées</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">98%</div>
                        <div class="stat-label">Clients satisfaits</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Entreprises</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Support</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3">Pourquoi choisir notre solution ?</h2>
                <p class="text-muted">Tout ce dont vous avez besoin pour gérer vos factures</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon icon-purple">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h4 class="mb-3">Rapide & Efficace</h4>
                        <p class="text-muted">Créez vos factures en quelques secondes avec notre interface intuitive et moderne.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon icon-green">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <h4 class="mb-3">Suivi en Temps Réel</h4>
                        <p class="text-muted">Visualisez vos revenus et suivi des paiements instantanément.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon icon-orange">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4 class="mb-3">Sécurisé</h4>
                        <p class="text-muted">Vos données sont protégées avec les dernières technologies de sécurité.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon icon-blue">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4 class="mb-3">Multi-devices</h4>
                        <p class="text-muted">Accédez à vos factures depuis votre ordinateur, tablette ou mobile.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Image Gallery Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&q=80" 
                         alt="Dashboard analytics" 
                         class="img-fluid rounded-3 shadow-lg">
                </div>
                <div class="col-lg-6 ps-lg-5 mt-4 mt-lg-0">
                    <h2 class="fw-bold mb-4">Interface Utilisateur Moderne</h2>
                    <div class="d-flex align-items-center mb-3">
                        <div class="feature-icon icon-purple me-3" style="width: 50px; height: 50px; font-size: 20px;">
                            <i class="fas fa-table"></i>
                        </div>
                        <div>
                            <h5 class="mb-0">Tableau de bord intuitif</h5>
                            <p class="text-muted mb-0">Visualisez toutes vos statistiques en un coup d'œil</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="feature-icon icon-green me-3" style="width: 50px; height: 50px; font-size: 20px;">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div>
                            <h5 class="mb-0">Gestion des clients</h5>
                            <p class="text-muted mb-0">Ajoutez et gérez facilement vos clients</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="feature-icon icon-orange me-3" style="width: 50px; height: 50px; font-size: 20px;">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <div>
                            <h5 class="mb-0">Export PDF</h5>
                            <p class="text-muted mb-0">Téléchargez vos factures en format PDF</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5">
        <div class="container">
            <div class="card bg-dark text-white p-5" style="border-radius: 20px; background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%) !important;">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h2 class="fw-bold mb-3">Prêt à commencer ?</h2>
                        <p class="mb-0">Rejoignez des centaines d'utilisateurs qui font confiance à notre solution.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                        <a href="{{ route('invoices.index') }}" class="btn btn-warning btn-custom">
                            Commencer maintenant <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-file-invoice me-2"></i> Gestion Factures
                    </h5>
                    <p class="text-white-50">La solution parfaite pour gérer vos factures professionnelles.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="d-flex justify-content-md-end gap-3">
                        <a href="{{ route('invoices.index') }}" class="text-white-50 text-decoration-none">
                            <i class="fas fa-file-invoice fa-lg"></i>
                        </a>
                        <a href="{{ route('invoices.clients') }}" class="text-white-50 text-decoration-none">
                            <i class="fas fa-users fa-lg"></i>
                        </a>
                        <a href="{{ route('account.profile') }}" class="text-white-50 text-decoration-none">
                            <i class="fas fa-user-cog fa-lg"></i>
                        </a>
                    </div>
                    <p class="text-white-50 mt-3 mb-0">© 2024 Gestion des Factures. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
