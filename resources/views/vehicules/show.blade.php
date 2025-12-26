<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails véhicule - Gestion Garage</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
                        <a class="nav-link active" href="/vehicules"><i class="bi bi-car-front"></i> Véhicules</a>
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
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-info text-white">
                        <h2 class="mb-0"><i class="bi bi-car-front"></i> Détails du véhicule</h2>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 p-3 bg-light border-start border-primary border-3">
                            <h6 class="text-muted mb-1"><i class="bi bi-tag"></i> Marque</h6>
                            <p class="fs-5 fw-bold mb-0">{{ $vehicule->marque }}</p>
                        </div>

                        <div class="mb-3 p-3 bg-light border-start border-primary border-3">
                            <h6 class="text-muted mb-1"><i class="bi bi-bookmark"></i> Modèle</h6>
                            <p class="fs-5 fw-bold mb-0">{{ $vehicule->modele }}</p>
                        </div>

                        <div class="mb-3 p-3 bg-light border-start border-primary border-3">
                            <h6 class="text-muted mb-1"><i class="bi bi-credit-card"></i> Immatriculation</h6>
                            <p class="fs-5 fw-bold mb-0"><span class="badge bg-info">{{ $vehicule->immatriculation }}</span></p>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="/vehicules" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Retour
                            </a>
                            <a href="/vehicules/{{ $vehicule->id }}/edit" class="btn btn-warning text-dark">
                                <i class="bi bi-pencil"></i> Éditer
                            </a>
                        </div>
                    </div>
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
