# USFAH Mémoire & Soutenance Manager

Application web de gestion des mémoires, soutenances et jurys universitaires — Université Saint-François d'Assise d'Haïti (USFAH).

Projet réalisé en **PHP procédural** (sans framework, sans architecture MVC) pour le cours de Programmation Web PHP.

## Stack technique

- PHP 8.x procédural + PDO (requêtes préparées uniquement)
- MySQL / MariaDB (InnoDB, clés étrangères)
- HTML5 / CSS3 (design system personnalisé) + Tailwind CSS (CDN)
- Sessions PHP + CSRF token sur toutes les actions sensibles

## Installation

1. **Base de données** — importer le schéma puis les données de démonstration (le flag `--default-character-set=utf8mb4` est nécessaire sous Windows pour préserver les accents) :
   ```
   mysql --default-character-set=utf8mb4 -u root < database/schema.sql
   mysql --default-character-set=utf8mb4 -u root < database/seed.sql
   ```
2. **Configuration** — par défaut l'application se connecte à `127.0.0.1`, base `usfah_soutenance`, utilisateur `root`, sans mot de passe (adapté à un environnement WAMP/XAMPP local). Pour un autre environnement, définir les variables d'environnement `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` (voir `config/database.php`).
3. **Serveur web** — placer le dossier dans `www/usfah-soutenance` (WAMP) et ouvrir `http://localhost/usfah-soutenance/`.

## Comptes de démonstration

| Rôle                    | E-mail                  | Mot de passe |
|-------------------------|--------------------------|--------------|
| Administrateur           | admin@usfah.edu          | `Admin#2026` |
| Responsable académique   | responsable@usfah.edu    | `Respo#2026` |

Les mots de passe sont stockés hachés (`password_hash`/`password_verify`) — ceux ci-dessus sont uniquement les valeurs en clair utilisées pour se connecter en démonstration.

## Structure du projet

```
usfah-soutenance/
├── config/          # connexion PDO, session/auth, CSRF
├── includes/        # header, navbar, sidebar, footer, helpers partagés
├── auth/            # connexion / déconnexion
├── dashboard/        # tableau de bord (statistiques en temps réel)
├── users/            # gestion des comptes (admin uniquement)
├── faculties/ · programs/ · students/     # structure académique
├── supervisors/ · jury-members/ · rooms/  # ressources humaines et logistiques
├── theses/ · corrections/                 # suivi des mémoires
├── defenses/ · results/                   # planification et évaluation
├── database/         # schema.sql, seed.sql
└── assets/css/       # design system (app.css) + Tailwind CDN
```

Chaque module suit le même schéma procédural : `index.php` (liste, recherche, filtres), `create.php`, `edit.php`, `delete.php` (POST + CSRF + confirmation), et `show.php` pour les fiches détaillées (étudiants, mémoires, soutenances).

## Règles métier appliquées

- Un étudiant ne peut avoir qu'un seul mémoire actif à la fois.
- Une salle ne peut pas accueillir deux soutenances au même moment (hors soutenances annulées).
- Un résultat ne peut être saisi que pour une soutenance au statut « Réalisée ».
- Une correction ne peut être ouverte que pour un mémoire au statut « À corriger ».
- Toute suppression est confirmée côté client et protégée côté serveur : une suppression qui casserait une relation (ex. faculté encore utilisée par des étudiants) est bloquée avec un message clair plutôt que de provoquer une erreur SQL.

## Sécurité

- Authentification par `password_hash()` / `password_verify()`, aucun mot de passe en clair stocké.
- Contrôle d'accès par rôle (`admin` / `responsable`) via `requireRole()`.
- Toutes les requêtes SQL utilisent des requêtes préparées PDO — aucune donnée `$_POST`/`$_GET` n'est concaténée dans du SQL.
- `htmlspecialchars()` systématique à l'affichage (via le helper `e()`).
- Jeton CSRF vérifié sur chaque formulaire POST.
- Pages privées protégées par `requireAuth()` / `requireRole()`.
