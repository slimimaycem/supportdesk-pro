# SupportDesk Pro

SupportDesk Pro est une application Laravel de gestion des demandes de support informatique pour une petite entreprise. L’interface et les messages sont en français. Elle propose un espace client, un espace agent et une console d’administration, avec une API REST authentifiée par Laravel Sanctum.

## Fonctionnalités

- Authentification par session, création de comptes clients et rôles `admin`, `agent`, `client`.
- Tableau de bord avec compteurs, activité hebdomadaire, résolution moyenne, tickets urgents/en retard et charge des agents.
- Tickets avec référence lisible, sujet de 20 à 160 caractères, catégories, priorités, statuts, assignation, échéance, recherche, filtres et pagination.
- Commentaires publics et notes internes, avec filtrage serveur et historique d’activité.
- Gestion des comptes admin/agent/client : création, rôles, activation/désactivation; un compte référencé dans l’historique des tickets, commentaires ou articles doit être désactivé plutôt que supprimé.
- Gestion des catégories et des articles FAQ.
- Export CSV protégé contre l’injection de formules dans les tableurs.
- API JSON versionnée (`/api/v1`) avec jetons Sanctum, pagination et ressources filtrées.
- Tests fonctionnels Pest, notamment pour l’isolation des tickets et la confidentialité des notes internes.

## Prérequis

- PHP 8.3 ou supérieur, avec `pdo_sqlite`, `mbstring`, `openssl` et `fileinfo`.
- Composer 2.
- Node.js et npm.

Le projet a été installé et vérifié avec PHP 8.5, Composer 2.8, Node.js 26 et npm 11. Laravel 13 et Pest 5 sont verrouillés par `composer.lock`.

## Installation locale (PowerShell)

Depuis la racine du projet :

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database\database.sqlite -Force
php artisan migrate --seed
npm.cmd install
npm.cmd run build
php artisan serve --port=8001
```

Ouvrez ensuite `http://127.0.0.1:8001`. Le port 8000 pouvant d�j� �tre utilis� par un autre projet, SupportDesk Pro d�marre ici sur un port d�di�. Les migrations créent les tables ; `--seed` ajoute les comptes, catégories, articles et tickets de démonstration. Pour reconstruire les données locales de zéro, utilisez `php artisan migrate:fresh --seed` **uniquement sur une base de développement** : cette commande efface les tables existantes.

Pour le développement front-end avec rechargement automatique, lancez `npm.cmd run dev` dans un second terminal pendant que `php artisan serve` fonctionne.

## Comptes de démonstration

Mot de passe commun de démonstration : **`Deskflow!2026`**

| Rôle | Adresse |
|---|---|
| Administratrice | `admin@deskflow.test` |
| Agent | `thomas@deskflow.test` |
| Agent | `lea@deskflow.test` |
| Agent | `yanis@deskflow.test` |
| Client | `sophie@atelier.test` |
| Client | `lucas@atelier.test` |
| Client | `emma@atelier.test` |
| Client | `nathan@atelier.test` |
| Client | `ines@atelier.test` |

Ces comptes sont exclusivement destinés au développement et à la démonstration locale. Changez ou retirez-les avant tout déploiement public.

Les nouveaux comptes créés par un administrateur reçoivent un mot de passe provisoire défini dans le formulaire. DeskFlow n’envoie pas d’invitation automatique : transmettez-le par un canal sécurisé. La suppression est réservée aux comptes sans historique ni activité associée.

## API REST

Toutes les routes API sont sous `/api/v1`. Les jetons sont créés avec `POST /api/v1/auth/login` :

```json
{
  "email": "sophie@atelier.test",
  "password": "Deskflow!2026",
  "device_name": "Postman"
}
```

Copiez la valeur `token` de la réponse, puis transmettez-la dans l’en-tête `Authorization: Bearer <token>`.
Une collection Postman prête à importer se trouve dans `postman/SupportDesk-Pro.postman_collection.json`. Elle enregistre automatiquement le jeton après la connexion.

| Méthode | Route | Description |
|---|---|---|
| `POST` | `/api/v1/auth/login` | Créer un jeton |
| `POST` | `/api/v1/auth/logout` | Révoquer le jeton courant |
| `GET` | `/api/v1/tickets` | Lister les tickets visibles, paginés (15 par page) |
| `POST` | `/api/v1/tickets` | Créer un ticket client |
| `GET` | `/api/v1/tickets/{id}` | Consulter un ticket autorisé |
| `PATCH` | `/api/v1/tickets/{id}` | Mettre à jour un ticket autorisé |
| `POST` | `/api/v1/tickets/{id}/comments` | Ajouter un commentaire public |

Les paramètres `status` et `priority` peuvent filtrer la liste. Une réponse de création renvoie HTTP `201`, une authentification manquante `401`, un accès interdit `403` et une entrée invalide `422`. Les ressources API ne contiennent ni e-mail des utilisateurs ni notes internes. Les agents ne voient que les tickets qui leur sont assignés et les clients uniquement leurs propres tickets.

## Tests

```powershell
php artisan test
```

ou directement :

```powershell
vendor\bin\pest
```

Les tests utilisent une base SQLite en mémoire configurée dans `phpunit.xml` et ne modifient pas la base locale.

## Structure des données

- `users` : identité, rôle et état actif.
- `categories` : classification des demandes.
- `tickets` : demandeur, agent assigné, statut, priorité et échéance.
- `comments` : conversation et notes internes (`is_internal`).
- `status_logs` : historique des actions et changements.
- `articles` : articles brouillons ou publiés.

Les relations Eloquent sont définies dans `app/Models`. Les droits de ticket sont centralisés dans `TicketPolicy`; les contrôles de rôles et de comptes actifs sont appliqués par middleware. Les entrées web et API sont validées avant les opérations de persistance.

## MySQL (option future)

Laravel conserve une configuration MySQL standard dans `config/database.php`. Pour basculer une installation dédiée, configurez `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` et `DB_PASSWORD` dans son fichier `.env`, puis exécutez les migrations sur cette base. Ne partagez jamais les identifiants MySQL et ne lancez pas `migrate:fresh` sur une base contenant des données à conserver.

## Publication

Avant une mise en production : définir `APP_ENV=production` et `APP_DEBUG=false`, utiliser un gestionnaire de secrets pour les clés, configurer HTTPS, sauvegarder la base, remplacer les comptes de démonstration, lancer les tests et construire les assets avec `npm run build`.
