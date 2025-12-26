<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Éditer véhicule - Gestion Garage</title>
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
                    <div class="card-header bg-warning text-dark">
                        <h2 class="mb-0"><i class="bi bi-pencil-square"></i> Éditer le véhicule</h2>
                    </div>
                    <div class="card-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong><i class="bi bi-exclamation-circle"></i> Erreurs :</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form method="POST" action="/vehicules/{{ $vehicule->id }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="marque" class="form-label">Marque</label>
                                <input type="text" id="marque" name="marque" class="form-control form-control-lg @error('marque') is-invalid @enderror" value="{{ $vehicule->marque }}" required>
                                @error('marque')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="modele" class="form-label">Modèle</label>
                                <input type="text" id="modele" name="modele" class="form-control form-control-lg @error('modele') is-invalid @enderror" value="{{ $vehicule->modele }}" required>
                                @error('modele')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="immatriculation" class="form-label">Immatriculation</label>
                                <input type="text" id="immatriculation" name="immatriculation" class="form-control form-control-lg @error('immatriculation') is-invalid @enderror" value="{{ $vehicule->immatriculation }}" required>
                                @error('immatriculation')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <a href="/vehicules" class="btn btn-secondary btn-lg">
                                    <i class="bi bi-x-circle"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-warning btn-lg text-dark">
                                    <i class="bi bi-check-circle"></i> Modifier
                                </button>
                            </div>
                        </form>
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
