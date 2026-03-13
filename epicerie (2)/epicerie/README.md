# 🛒 La Liste v3 — Avec Épicerie Virtuelle

## Fichiers
- `index.html` — App principale (React + Babel)
- `catalog.js` — Catalogue de 1090 produits (11 catégories, 67 sous-catégories)
- `api.php` — Backend PHP (stockage JSON)
- `sw.js` — Service Worker (cache offline)
- `data/.htaccess` — Protection du dossier de données

## Déploiement (cPanel)
1. Uploader tous les fichiers dans un dossier (ex: `public_html/liste/`)
2. S'assurer que le dossier `data/` existe et est writable (permissions 755)
3. Accéder via `https://tondomaine.com/liste/`

## Fonctionnalités
- **Onglet Liste** : liste partagée avec catégories, sync auto, swipe, historique
- **Onglet Épicerie** : parcourir 1090 produits par rayon, recherche, ajout rapide
- **Produits personnalisés** : ajouter vos propres produits au catalogue
- **Sync** : rafraîchissement auto toutes les 10 secondes
- **Offline** : fonctionne hors ligne grâce au Service Worker
