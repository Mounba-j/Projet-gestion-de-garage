<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Garage - Tableau de Bord</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .hover-shadow {
            transition: all 0.3s ease;
        }
        .hover-shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="/">
                <i class="bi bi-tools"></i> Gestion Garage
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/vehicules"><i class="bi bi-car-front"></i> Véhicules</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/reparations"><i class="bi bi-tools"></i> Réparations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/techniciens"><i class="bi bi-person-gear"></i> Techniciens</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid py-5">
        <!-- Header -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-white">
                    <div class="card-body p-5">
                        <h1 class="display-4 fw-bold mb-2"><i class="bi bi-tools"></i> Tableau de Bord</h1>
                        <p class="text-muted fs-5">Gestion complète de votre garage automobile</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="row g-4 mb-5">
            <!-- Véhicules Card -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 hover-shadow">
                    <div class="card-body text-center p-4">
                        <div class="display-1 text-primary mb-3">
                            <i class="bi bi-car-front"></i>
                        </div>
                        <h5 class="card-title fw-bold">Véhicules</h5>
                        <p class="text-muted mb-3">Gérez l'inventaire de vos véhicules</p>
                        <div class="display-5 fw-bold text-primary mb-4">{{ $vehiculesCount }}</div>
                        <a href="/vehicules" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-arrow-right"></i> Gérer
                        </a>
                    </div>
                </div>
            </div>

            <!-- Réparations Card -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 hover-shadow">
                    <div class="card-body text-center p-4">
                        <div class="display-1 text-success mb-3">
                            <i class="bi bi-tools"></i>
                        </div>
                        <h5 class="card-title fw-bold">Réparations</h5>
                        <p class="text-muted mb-3">Suivez les réparations en cours</p>
                        <div class="display-5 fw-bold text-success mb-4">{{ $reparationsCount }}</div>
                        <a href="/reparations" class="btn btn-success btn-lg w-100">
                            <i class="bi bi-arrow-right"></i> Voir
                        </a>
                    </div>
                </div>
            </div>

            <!-- Techniciens Card -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 hover-shadow">
                    <div class="card-body text-center p-4">
                        <div class="display-1 text-info mb-3">
                            <i class="bi bi-person-gear"></i>
                        </div>
                        <h5 class="card-title fw-bold">Techniciens</h5>
                        <p class="text-muted mb-3">Gérez votre équipe</p>
                        <div class="display-5 fw-bold text-info mb-4">{{ $techniciensCount }}</div>
                        <a href="/techniciens" class="btn btn-info btn-lg w-100">
                            <i class="bi bi-arrow-right"></i> Gérer
                        </a>
                    </div>
                </div>
            </div>
        </div>

       

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container-fluid">
            <p class="mb-0">&copy; 2025 Gestion Garage - Tous droits réservés</p>
        </div>
    </footer>
</body>
</html>
