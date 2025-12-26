@echo off
REM Test API Garage

echo === Test GET /api/vehicules ===
curl http://localhost:8000/api/vehicules
echo.
echo.

echo === Test POST /api/vehicules ===
curl -X POST http://localhost:8000/api/vehicules ^
  -H "Content-Type: application/json" ^
  -d "{\"marque\": \"Toyota\", \"modele\": \"Corolla\", \"immatriculation\": \"ABC123\"}"
echo.
echo.

echo === Test GET /api/techniciens ===
curl http://localhost:8000/api/techniciens
echo.
echo.

echo === Test POST /api/techniciens ===
curl -X POST http://localhost:8000/api/techniciens ^
  -H "Content-Type: application/json" ^
  -d "{\"nom\": \"Dupont\", \"prenom\": \"Jean\"}"
echo.
