# SA Moderne — Système ERP de Gestion de Mobilier sur Mesure

**SA Moderne** est une application web de gestion interne conçue pour un atelier de fabrication de meubles sur mesure : **cuisines, dressings, armoires, meubles TV et chambres à coucher** (finitions **MDF**, **Mélaminé** et **High Gloss**).

> **État actuel — Étape 1 (Socle & Fondation) :** Base Laravel propre, minimaliste, bilingue (Français / Arabe RTL), responsive & tactile, 100 % fonctionnelle hors-ligne (aucune dépendance CDN ou police externe).

---

## Stack Technique

- **Backend :** PHP 8.2+ / Laravel 12
- **Base de données :** MySQL (`sa_moderne`)
- **Frontend :** Blade, Tailwind CSS v4, Vite (assets 100 % locaux / hors-ligne)
- **Internationalisation :** Français (`fr`) & Arabe (`ar` avec support natif `RTL`)
- **Stockage fichiers :** Disque local `storage/app/public` prêt pour les photos de chantiers et plans 3D

---

## Installation Locale

1. **Cloner le dépôt et installer les dépendances PHP & JS :**
   ```bash
   git clone https://github.com/lakhdar-djiad/SA-Moderne-ERP-System.git "SA Moderne"
   cd "SA Moderne"
   composer install
   npm install
   ```

2. **Configurer l'environnement :**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Vérifiez les paramètres MySQL dans `.env` (`DB_DATABASE=sa_moderne`).

3. **Lancer les migrations, le seeder administrateur et le lien symbolique de stockage :**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
   - Compte par défaut créé par le seeder : `admin@samoderne.dz` / `password`

4. **Compiler les assets et démarrer le serveur :**
   ```bash
   npm run build
   php artisan serve
   ```

---

## Architecture & Feuille de Route Métier

- **Étape 1 (Terminée) — Socle & Authentification :**
  - Authentification sécurisée (connexion, déconnexion avec confirmation tactile, protection anti-brute-force, gestion d'expiration de session)
  - Layout principal responsive & tactile (barre latérale repliable mémorisée, cibles tactiles ≥ 44px, 100 % hors-ligne)
  - Bascule instantanée Français / Arabe (LTR / RTL)
  - Tableau de bord d'accueil minimaliste

- **Étapes suivantes (À venir) :**
  1. **Clients :** Fiches clients, coordonnées, adresses de livraison/chantier et historique des projets.
  2. **Projets & Commandes :** Type de meuble (cuisine, dressing, armoire, meuble TV, chambre à coucher), finitions (MDF, Mélaminé, High Gloss), téléversement de photos et plans 3D (`storage/app/public`), saisie manuelle des matériaux et du prix, suivi d'avancement.
  3. **Paiements & Acomptes :** Enregistrement des acomptes et versements successifs, calcul automatique du reste à payer.
  4. **Tableau de bord métier :** Indicateurs clés d'activité, commandes en cours de fabrication et soldes restants à encaisser.
