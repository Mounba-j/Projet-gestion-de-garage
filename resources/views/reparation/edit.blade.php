<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Éditer réparation - Gestion Garage</title>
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
                        <h1 class="mb-4"><i class="bi bi-tools"></i> Éditer la réparation</h1>

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle"></i>
                                <ul class="mb-0 ms-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form method="POST" action="/reparations/{{ $reparation->id }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="vehicules_id" class="form-label"><i class="bi bi-car-front"></i> Véhicule</label>
                                <select id="vehicules_id" name="vehicules_id" class="form-control @error('vehicules_id') is-invalid @enderror">
                                    @foreach ($vehicules as $vehicule)
                                        <option value="{{ $vehicule->id }}" {{ $reparation->vehicules_id == $vehicule->id ? 'selected' : '' }}>
                                            {{ $vehicule->marque }} {{ $vehicule->modele }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('vehicules_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="date" class="form-label"><i class="bi bi-calendar"></i> Date</label>
                                <input type="date" id="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ $reparation->date }}">
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label"><i class="bi bi-chat-left-text"></i> Description</label>
                                <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ $reparation->description }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="techniciens" class="form-label"><i class="bi bi-person-gear"></i> Techniciens assignés</label>
                                <select id="techniciens" name="techniciens[]" class="form-control @error('techniciens') is-invalid @enderror" multiple size="5">
                                    @foreach ($techniciens as $technicien)
                                        <option value="{{ $technicien->id }}" {{ $reparation->techniciens->contains($technicien->id) ? 'selected' : '' }}>
                                            {{ $technicien->prenom }} {{ $technicien->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted d-block mt-2"><i class="bi bi-info-circle"></i> Sélectionnez un ou plusieurs techniciens (Ctrl+Clic)</small>
                                @error('techniciens')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="/reparations" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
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
