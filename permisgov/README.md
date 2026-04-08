# PermisGov — Système de Gestion des Permis

Application Laravel 11 de gestion des permis gouvernementaux (Sénégal).

---

## Prérequis
- PHP >= 8.2 (avec extensions : pdo_mysql, mbstring, openssl, tokenizer, xml, ctype, json, bcmath, fileinfo)
- Composer
- MySQL / MariaDB (XAMPP recommandé)

---

## Installation rapide (XAMPP Windows)

### 1. Préparer l'environnement
- Télécharger et installer XAMPP : https://www.apachefriends.org
- Ajouter `C:\xampp\php` au PATH Windows
- Télécharger et installer Composer : https://getcomposer.org/Composer-Setup.exe

### 2. Copier le projet
```
Copier le dossier permisgov dans : C:\xampp\htdocs\permisgov
```

### 3. Ouvrir un terminal dans le dossier
```bash
cd C:\xampp\htdocs\permisgov
```

### 4. Installer les dépendances
```bash
composer install
```

### 5. Configurer l'environnement
```bash
copy .env.example .env
php artisan key:generate
```

### 6. Créer la base de données
- Ouvrir phpMyAdmin : http://localhost/phpmyadmin
- Créer une base de données nommée : `permisgov`
- Encodage : `utf8mb4_unicode_ci`

### 7. Configurer .env
Ouvrir le fichier `.env` et vérifier :
```
DB_DATABASE=permisgov
DB_USERNAME=root
DB_PASSWORD=
```

### 8. Créer les tables et données de démo
```bash
php artisan migrate --seed
```

### 9. Créer le lien storage
```bash
php artisan storage:link
```

### 10. Lancer le serveur
```bash
php artisan serve
```

Ouvrir : **http://localhost:8000**

---

## Comptes de démonstration

| Rôle | Email | Mot de passe | Accès |
|------|-------|-------------|-------|
| **Admin** | admin@permisgov.sn | password | Tout |
| **Policier** | i.diallo@police.sn | password | Conduite + Port d'arme |
| **Policier** | f.seck@police.sn | password | Conduite + Port d'arme |
| **Urbanisme** | m.ndiaye@urbanisme.sn | password | Construction |
| **Commerce** | a.ba@commerce.sn | password | Commercial |
| **Demandeur** | m.sow@gmail.com | password | Espace citoyen |
| **Demandeur** | a.diop@gmail.com | password | Espace citoyen |

---

## Architecture des rôles

### 👑 Administrateur
- Tableau de bord global avec statistiques
- Gestion de toutes les demandes (approuver / rejeter)
- Création des comptes agents
- Visualisation et traitement de toutes les infractions
- Peut suspendre des permis suite à une infraction

### 🚓 Agent Policier
- Accès **uniquement** aux permis de conduire ET port d'arme
- Consultation des permis dans sa compétence
- Signalement d'infractions (avec photo + description)
- Ne peut PAS approuver/rejeter des demandes

### 🏗️ Agent Urbanisme
- Accès **uniquement** aux permis de construire
- Même logique : consultation + signalement

### 🏪 Agent Commerce
- Accès **uniquement** aux licences commerciales
- Même logique : consultation + signalement

### 👤 Demandeur (citoyen)
- Inscription publique
- Dépôt de demandes avec upload de documents
- Suivi en temps réel
- Consultation de ses permis délivrés

---

## Types de permis

| Type | Frais | Validité | Documents requis |
|------|-------|----------|-----------------|
| **Permis de conduire** | 25 000 FCFA | 10 ans | Certificat code, CNI, Certificat médical |
| **Port d'arme** | 75 000 FCFA | 2 ans | Certificat tir, CNI, Casier judiciaire, Justificatif |
| **Construire** | 150 000 FCFA | 3 ans | Plan architectural, Titre foncier |
| **Commercial** | 50 000 FCFA | 1 an | RCCM, NINEA, CNI gérant |

---

## Structure du projet

```
permisgov/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/        # Dashboard, Demandes, Agents, Infractions
│   │   │   ├── Agent/        # Dashboard, Permis (filtrés), Infractions
│   │   │   ├── Auth/         # Login, Register
│   │   │   └── Demandeur/    # Dashboard, Demandes, Permis
│   │   └── Middleware/
│   │       ├── CheckRole.php         # Contrôle admin/agent/demandeur
│   │       └── CheckTypePermis.php   # Filtre par type de permis
│   └── Models/
│       ├── User.php           # Avec typesPermisAccessibles()
│       ├── TypePermis.php
│       ├── DemandePermis.php
│       ├── Permis.php
│       ├── Infraction.php
│       └── DocumentDemande.php
├── database/
│   ├── migrations/            # 1 fichier, toutes les tables
│   └── seeders/               # Tous les comptes + données démo
├── resources/views/
│   ├── layouts/app.blade.php  # Layout avec sidebar dynamique
│   ├── auth/                  # Login + Register
│   ├── admin/                 # Dashboard, demandes, agents, sanctions
│   ├── agent/                 # Dashboard, permis, signalements
│   └── demandeur/             # Dashboard, demandes, permis
└── routes/web.php             # Routes avec middleware role:
```
