# CarteVisiteNFC — Plateforme SaaS de cartes de visite digitales NFC & QR Code

Plateforme multi-entreprises (multi-tenant) développée sous **Laravel 12 + MySQL + Blade + Tailwind CSS**, conçue pour vendre et gérer des cartes de visite PVC physiques (puce NFC NTAG213/215 + QR code au verso) avec page profil mobile-first, téléchargement vCard 3.0 en un clic et suivi des scans.

---

## Fonctionnalités principales

- **Page profil publique mobile-first (`/c/{slug}`)** :
  - Chargement rapide (< 2 s), `noindex, nofollow`, mode sombre automatique.
  - Palette dynamique par entreprise via variables CSS (`--brand-*`) avec **calcul automatique du contraste WCAG AA** (aucun texte illisible).
  - Multilingue **FR / AR (RTL) / EN**.
  - Téléchargement **vCard 3.0 (`.vcf`)** compatible iPhone et Android (`/c/{slug}/vcard`).
  - Page élégante *« Carte indisponible »* si le profil, la carte ou l'entreprise est désactivé.
- **QR Codes & Encodage NFC** :
  - Génération **SVG vectoriel** et **PNG haute résolution (~1048×1048 px)** par employé.
  - Export **ZIP en lot** de tous les QR codes d'une entreprise + **export CSV** des URLs NFC (`/c/{slug}?s=nfc`).
- **Espace Administration Entreprise (`/admin`)** :
  - Tableau de bord (KPIs, top profils, répartition NFC/QR).
  - CRUD employés, changement immédiat du statut de carte (`Active`, `Inactive`, `Perdue`).
  - **Import CSV en masse** avec validation ligne par ligne et rapport d'erreurs.
  - Personnalisation de marque (logo, couleurs) avec **aperçu mobile en direct** et audit WCAG AA.
  - Statistiques détaillées (7j / 30j / 90j) et export CSV.
- **Espace Employé (`/employee/profile`)** : édition des coordonnées autorisées et photo.
- **Espace Super Admin (`/super-admin`)** : gestion des entreprises clientes et de leurs administrateurs.

---

## Installation locale

### Prérequis
- PHP **8.2+** (8.3 recommandé en production) avec extensions `gd`, `zip`, `pdo_mysql`, `mbstring`, `xml`, `fileinfo`
- Composer 2.x
- Node.js 20+ & npm
- MySQL 8 (ou SQLite pour test rapide)

### Étapes

```powershell
# 1. Installer les dépendances PHP et JS
composer install
npm install
npm run build

# 2. Configurer l'environnement
copy .env.example .env
php artisan key:generate

# 3. Configurer la base MySQL dans .env (DB_DATABASE=cartevistenfc, etc.)
# puis exécuter les migrations et les données de démo MHIRSI ABRASIVES :
php artisan migrate --seed

# 4. Créer le lien public/storage (optionnel sous Windows grâce à la route /media)
php artisan storage:link

# 5. Lancer le serveur de développement
php artisan serve
```

Ouvrir `http://127.0.0.1:8000`.

---

## Comptes de démonstration (`MhirsiDemoSeeder`)

Mot de passe commun : `Password123!`

| Rôle | Email | URL d'accès |
|---|---|---|
| **Super Admin** | `admin@cartevistenfc.tn` | `/super-admin/companies` |
| **Admin Entreprise (MHIRSI ABRASIVES)** | `admin@mhirsiabrasives.com` | `/admin/dashboard` |
| **Employé (Karim Ben Ali)** | `k.benali@mhirsiabrasives.com` | `/employee/profile` |

Carte publique de démonstration : `/c/karim-ben-ali-1001`

---

## Tests automatisés

```powershell
php artisan test
```

---

## Guides opérationnels (`docs/`)

- [Guide d'encodage NFC (NTAG213 / NTAG215)](docs/NFC_ENCODING_GUIDE.md)
- [Guide d'impression des cartes PVC (85,6 × 54 mm)](docs/PRINT_CARD_GUIDE.md)
- [Guide de déploiement sur VPS (Nginx, PHP-FPM, MySQL, HTTPS, sauvegardes)](docs/VPS_DEPLOYMENT_GUIDE.md)
