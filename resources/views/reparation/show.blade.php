<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails réparation - Gestion Garage</title>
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
                        <a class="nav-link" href="/vehicules"><i class="bi bi-car-front"></i> Véhicules</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/reparations"><i class="bi bi-tools"></i> Réparations</a>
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
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="mb-4"><i class="bi bi-tools"></i> Détails de la réparation</h1>

                        <div class="mb-3 p-3 bg-light border-start border-4 border-primary">
                            <h6 class="text-muted mb-2"><i class="bi bi-car-front"></i> Véhicule</h6>
                            <div class="fw-bold fs-5">{{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}</div>
                        </div>

                        <div class="mb-3 p-3 bg-light border-start border-4 border-primary">
                            <h6 class="text-muted mb-2"><i class="bi bi-calendar"></i> Date</h6>
                            <div class="fw-bold fs-5">{{ $reparation->date }}</div>
                        </div>

                        <div class="mb-3 p-3 bg-light border-start border-4 border-primary">
                            <h6 class="text-muted mb-2"><i class="bi bi-chat-left-text"></i> Description</h6>
                            <div class="fs-5">{{ $reparation->description }}</div>
                        </div>

                        <div class="mb-4 p-3 bg-light border-start border-4 border-primary">
                            <h6 class="text-muted mb-2"><i class="bi bi-person-gear"></i> Techniciens</h6>
                            @if ($reparation->techniciens->isEmpty())
                                <em class="text-muted">Aucun technicien assigné</em>
                            @else
                                <ul class="list-group list-group-flush">
                                    @foreach ($reparation->techniciens as $technicien)
                                        <li class="list-group-item bg-transparent px-0">
                                            <i class="bi bi-person"></i> {{ $technicien->prenom }} {{ $technicien->nom }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/reparations" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Retour
                            </a>
                            <a href="/reparations/{{ $reparation->id }}/edit" class="btn btn-primary">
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
        