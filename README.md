# Kaelios SMS v2 — Système de Gestion de Stock

## Prérequis
- PHP 8.1+ avec extension `pgsql`
- PostgreSQL 14+
- Serveur web : Apache ou Nginx

## Installation

### 1. Base de données
```sql
CREATE DATABASE gestion_stock;
CREATE USER gestion_stock_user WITH PASSWORD 'MotDePasseFort2024!';
GRANT ALL PRIVILEGES ON DATABASE gestion_stock TO gestion_stock_user;
```
Puis importer le schéma :
```bash
psql -U gestion_stock_user -d gestion_stock -f gestion_stock.sql
```

### 2. Configuration
Copier `.env.example` en `.env` et adapter les valeurs :
```bash
cp .env.example .env
```
Ou définir des variables d'environnement sur le serveur.

### 3. Déploiement
Placer le dossier dans la racine web (ex: `/var/www/html/kaelios_sms`).

La variable `BASE_URL` est auto-détectée depuis le nom du dossier.

### 4. Connexion initiale
- **Login :** `admin`
- **Mot de passe :** `password` *(changer immédiatement dans Mon Profil)*

## Structure
```
kaelios_sms/
├── config.php                  # Configuration & classe Database
├── index.php                   # Dashboard
├── gestion_stock.sql           # Schéma PostgreSQL complet
├── common/                     # Composants partagés (CSS, Menu, Header, Footer)
├── approvisionnement/          # Module achats fournisseurs
├── ventes/                     # Module ventes clients + caisse POS
├── structure/                  # Catalogue produits, stock, dépôts, rapports
└── utilisateurs/               # Auth, rôles, permissions, groupes
```

## Fonctionnalités
- ✅ Gestion fournisseurs (CRUD + paiements)
- ✅ Commandes achat + réceptions + stock automatique
- ✅ Factures fournisseurs + règlement
- ✅ Gestion clients + catégories
- ✅ Commandes vente + livraisons + retours
- ✅ Facturation client + encaissements
- ✅ Caisse POS (vente au comptant + ticket)
- ✅ Catalogue produits + familles + dépôts
- ✅ État du stock + alertes + entrées manuelles
- ✅ Rapports achats / ventes / stock avec filtres
- ✅ PDF imprimables (bons, factures, livraisons)
- ✅ Gestion utilisateurs + rôles + permissions + groupes
- ✅ Changement de mot de passe
