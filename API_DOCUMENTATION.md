# API Garage - Documentation

## Configuration API

L'API est disponible sur : `http://localhost:8000/api`

### Endpoints Disponibles

#### Véhicules

**GET** `/api/vehicules` - Lister tous les véhicules
```bash
curl http://localhost:8000/api/vehicules
```

**POST** `/api/vehicules` - Créer un véhicule
```bash
curl -X POST http://localhost:8000/api/vehicules \
  -H "Content-Type: application/json" \
  -d '{
    "marque": "Toyota",
    "modele": "Corolla",
    "immatriculation": "ABC123"
  }'
```

**GET** `/api/vehicules/{id}` - Afficher un véhicule
```bash
curl http://localhost:8000/api/vehicules/1
```

**PUT** `/api/vehicules/{id}` - Modifier un véhicule
```bash
curl -X PUT http://localhost:8000/api/vehicules/1 \
  -H "Content-Type: application/json" \
  -d '{
    "marque": "Honda",
    "modele": "Civic"
  }'
```

**DELETE** `/api/vehicules/{id}` - Supprimer un véhicule
```bash
curl -X DELETE http://localhost:8000/api/vehicules/1
```

---

#### Réparations

**GET** `/api/reparations` - Lister toutes les réparations
```bash
curl http://localhost:8000/api/reparations
```

**POST** `/api/reparations` - Créer une réparation
```bash
curl -X POST http://localhost:8000/api/reparations \
  -H "Content-Type: application/json" \
  -d '{
    "vehicules_id": 1,
    "date": "2025-12-26",
    "description": "Changement d'\''huile moteur"
  }'
```

**GET** `/api/reparations/{id}` - Afficher une réparation
```bash
curl http://localhost:8000/api/reparations/1
```

**PUT** `/api/reparations/{id}` - Modifier une réparation
```bash
curl -X PUT http://localhost:8000/api/reparations/1 \
  -H "Content-Type: application/json" \
  -d '{
    "description": "Maintenance complète"
  }'
```

**DELETE** `/api/reparations/{id}` - Supprimer une réparation
```bash
curl -X DELETE http://localhost:8000/api/reparations/1
```

---

#### Techniciens

**GET** `/api/techniciens` - Lister tous les techniciens
```bash
curl http://localhost:8000/api/techniciens
```

**POST** `/api/techniciens` - Créer un technicien
```bash
curl -X POST http://localhost:8000/api/techniciens \
  -H "Content-Type: application/json" \
  -d '{
    "nom": "Dupont",
    "prenom": "Jean"
  }'
```

**GET** `/api/techniciens/{id}` - Afficher un technicien
```bash
curl http://localhost:8000/api/techniciens/1
```

**PUT** `/api/techniciens/{id}` - Modifier un technicien
```bash
curl -X PUT http://localhost:8000/api/techniciens/1 \
  -H "Content-Type: application/json" \
  -d '{
    "prenom": "Pierre"
  }'
```

**DELETE** `/api/techniciens/{id}` - Supprimer un technicien
```bash
curl -X DELETE http://localhost:8000/api/techniciens/1
```

---

## Codes de Réponse HTTP

- **200 OK** - Requête réussie
- **201 Created** - Ressource créée avec succès
- **204 No Content** - Suppression réussie
- **400 Bad Request** - Données invalides
- **404 Not Found** - Ressource non trouvée
- **422 Unprocessable Entity** - Erreur de validation

## Validation des Données

### Véhicule
- `marque` : requis, chaîne, max 255 caractères
- `modele` : requis, chaîne, max 255 caractères
- `immatriculation` : requis, chaîne, max 255 caractères, unique

### Réparation
- `vehicules_id` : requis, doit exister dans la table vehicules
- `date` : requis, format date
- `description` : requis, chaîne

### Technicien
- `nom` : requis, chaîne, max 255 caractères
- `prenom` : requis, chaîne, max 255 caractères
