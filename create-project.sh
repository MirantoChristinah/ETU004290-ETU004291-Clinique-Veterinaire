
#!/bin/bash

echo "=== Configuration du projet FlightPHP ==="

# Dossiers nécessaires
directories=(
    "public/assets"
    "app/config"
    "app/controllers"
    "app/models"
    "app/middlewares"
    "app/helpers"
    "app/views/layouts"
    "app/views/errors"
    "app/views/auth"
    "app/views/clients"
    "app/views/animaux"
    "app/views/produits"
    "app/views/commandes"
    "app/views/dashboard"
    "app/views/profil"
    "database"
)

# Créer uniquement les dossiers manquants
for dir in "${directories[@]}"; do
    if [ ! -d "$dir" ]; then
        mkdir -p "$dir"
        echo "[DOSSIER CRÉÉ] $dir"
    fi
done

# Fichiers nécessaires
files=(
    "public/index.php"
    "public/.htaccess"
    "app/config/config.php"
    "app/config/services.php"
    "app/config/routes.php"
    "app/controllers/AuthController.php"
    "app/controllers/ClientController.php"
    "app/controllers/AnimalController.php"
    "app/controllers/ProduitController.php"
    "app/controllers/CategorieController.php"
    "app/controllers/CommandeController.php"
    "app/controllers/DashboardController.php"
    "app/controllers/ProfilController.php"
    "app/controllers/UtilisateurController.php"
    "app/models/Client.php"
    "app/models/Animal.php"
    "app/models/Produit.php"
    "app/models/Categorie.php"
    "app/models/Commande.php"
    "app/models/Utilisateur.php"
    "app/middlewares/AuthMiddleware.php"
    "app/middlewares/RoleMiddleware.php"
    "app/helpers/csrf.php"
    "app/helpers/validation.php"
    "app/helpers/flash.php"
    "app/views/layouts/main.php"
    "app/views/layouts/menu.php"
    "app/views/errors/403.php"
    "app/views/errors/404.php"
    "database/schema.sql"
    "database/seed.sql"
    "database/clinique.db"
)

# Créer uniquement les fichiers manquants
for file in "${files[@]}"; do
    if [ ! -e "$file" ]; then
        touch "$file"
        echo "[FICHIER CRÉÉ] $file"
    fi
done

echo ""
echo "=== Opération terminée ==="
