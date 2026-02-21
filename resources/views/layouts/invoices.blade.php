<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion des Factures')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #174069;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
        }
        .sidebar a:hover {
            background-color: #1c4b7b;
        }
        .sidebar a.active {
            background-color: #0d6efd;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-none d-md-block sidebar py-3">
                <div class="text-center mb-4">
                    <h5 class="text-white">📄 Facturation</h5>
                </div>
                <a href="{{ route('invoices.index') }}" class="{{ request()->routeIs('invoices.index') ? 'active' : '' }}">
                    <i class="fas fa-file-invoice me-2"></i> Factures
                </a>
                <a href="{{ route('invoices.clients') }}" class="{{ request()->routeIs('invoices.clients*') ? 'active' : '' }}">
                    <i class="fas fa-users me-2"></i> Clients
                </a>
                <a href="{{ route('account.profile') }}" class="{{ request()->routeIs('account.*') ? 'active' : '' }}">
                    <i class="fas fa-user-cog me-2"></i> Mon Compte
                </a>
                <a href="{{ route('welcome') }}">
                    <i class="fas fa-home me-2"></i> Accueil
                </a>
            </nav>

            <!-- Main content -->
            <main class="col-md-10 ms-sm-auto px-4 py-4">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
