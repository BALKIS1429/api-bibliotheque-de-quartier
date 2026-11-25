# api-bibliotheque-de-quartier

API REST d'une bibliothèque de quartier, écrite avec Laravel 13 et protégée par des jetons Sanctum. Elle permet de consulter le catalogue de livres, de le filtrer par genre ou par mot-clé, et de le modifier depuis un client autorisé.

## Description

Le quartier met ses livres à disposition : chaque livre appartient à un membre qui l'a inscrit au catalogue, à un genre, et porte plusieurs mots-clés. L'API expose la lecture à tous et réserve l'écriture au propriétaire du livre. Elle sert de support à une application mobile ou à un site séparé, sans session ni cookie : chaque requête protégée présente un jeton.

Le projet reprend les notions du Mini-CMS : Form Requests, Resource, Policy, chargement anticipé, filtres validés et tests Pest. Il ne contient aucune page : `php artisan serve` suffit.

## Les quatre rôles

| Rôle | Modèle | Relations | Rôle dans le domaine |
|---|---|---|---|
| Propriétaire | `User` | hasMany `Livre` | Membre qui inscrit et gère ses livres |
| Ressource principale | `Livre` | belongsTo `User`, belongsTo `Genre`, belongsToMany `MotCle` | Un ouvrage du catalogue |
| Ressource parente | `Genre` | hasMany `Livre` | Roman, Policier, Jeunesse ; lecture seule, `slug` unique |
| Étiquette | `MotCle` | belongsToMany `Livre` | Classique, Aventure, Amitié, Voyage, Mystère ; table pivot `livre_mot_cle` |

Les colonnes métier de `Livre`, sans compter les clés étrangères ni les timestamps : `titre`, `slug`, `auteur`, `resume`, `annee_publication`, `nombre_exemplaires`, `disponible`, `date_acquisition`. `annee_publication` et `nombre_exemplaires` sont numériques et validés avec `min` ; `disponible` et `date_acquisition` sont déclarés dans `casts()`.

## Installation

Le projet utilise SQLite et ne contient aucune page : il n'y a ni `npm install` ni `npm run build`.

### Bash (Git Bash, macOS, Linux)

```bash
git clone https://github.com/BALKIS1429/api-bibliotheque-de-quartier.git
cd api-bibliotheque-de-quartier
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan test
php artisan serve
```

### PowerShell (Windows)

```powershell
git clone https://github.com/BALKIS1429/api-bibliotheque-de-quartier.git
cd api-bibliotheque-de-quartier
composer install
copy .env.example .env
php artisan key:generate
New-Item -ItemType File database\database.sqlite
php artisan migrate:fresh --seed
php artisan test
php artisan serve
```

L'API répond ensuite sur [http://localhost:8000/api/livres](http://localhost:8000/api/livres). Le seeder crée 3 genres, 5 mots-clés, 3 utilisateurs et 20 livres avec leurs mots-clés.

## Comptes de test

Tous les mots de passe valent `password`.

| Compte | E-mail | Mot de passe |
|---|---|---|
| Bureau de la bibliothèque | `biblio@example.com` | `password` |
| Lecteur Test | `lecteur@example.com` | `password` |
| Troisième membre (e-mail aléatoire) | généré par la fabrique | `password` |

Le troisième compte sert à vérifier le `403` : modifier le livre d'un autre membre est interdit.

## Endpoints

| # | Méthode | URI | Accès | Réponse |
|---|---|---|---|---|
| 1 | POST | `/api/login` | public | `201` avec `token` et `token_type` ; `422` si identifiants invalides |
| 2 | POST | `/api/logout` | jeton | `204` ; `401` sans jeton |
| 3 | GET | `/api/livres` | public | `200`, liste paginée ; filtres `?genre=<slug>`, `?mot_cle=<slug>`, `?per_page=` |
| 4 | GET | `/api/livres/{livre}` | public | `200` ; `404` si inexistant |
| 5 | POST | `/api/livres` | jeton | `201`, propriétaire = utilisateur connecté, mots-clés synchronisés ; `401`, `422` |
| 6 | PUT/PATCH | `/api/livres/{livre}` | jeton + Policy | `200` ; `401`, `403`, `404`, `422` |
| 7 | DELETE | `/api/livres/{livre}` | jeton + Policy | `204` ; `401`, `403`, `404` |
| 8 | GET | `/api/genres` | public | `200`, avec `livres_count` |
| 9 | GET | `/api/genres/{genre}` | public | `200` ; `404` si inexistant |
| + | GET | `/api/mots-cles`, `/api/mots-cles/{motCle}` | public | `200`, avec `livres_count` ; `404` si inexistant |
| + | GET | `/api/user` | jeton | profil de l'utilisateur du jeton |

Les listes de livres renvoient `data`, `links` et `meta` ; les genres et les mots-clés renvoient une seule clé `data`, sans pagination.

## Authentification par jeton

L'API ne garde pas de session. Chaque requête protégée envoie l'en-tête `Authorization: Bearer <jeton>`.

1. `POST /api/login` avec un corps JSON `{"email": "...", "password": "..."}`. La réponse `201` contient un `token`, affiché une seule fois ; la base ne garde que son empreinte SHA-256.
2. Envoyer ce jeton dans chaque requête protégée, avec l'en-tête `Accept: application/json`.
3. `POST /api/logout` supprime le jeton courant : il ne fonctionne plus.

Le jeton n'a pas d'expiration par défaut ; il reste valide jusqu'à la déconnexion.

## Codes d'erreur

| Code | Cas | Corps |
|---|---|---|
| `401` | aucun jeton, jeton inconnu ou révoqué | `{"message": "Unauthenticated."}` |
| `403` | jeton valide mais livre d'un autre membre | `{"message": "This action is unauthorized."}` |
| `404` | livre, genre ou mot-clé inexistant | `{"message": "No query results for model [...]"}` |
| `422` | données invalides, identifiants incorrects ou slug inconnu dans un filtre | `{"message": "...", "errors": {...}}` |

L'ordre des contrôles est : authentification (`401`), liaison du modèle (`404`), autorisation (`403`), validation (`422`).

## Exemple curl.exe

Connexion, puis création d'un livre avec le jeton renvoyé :

```bash
curl.exe -X POST -H "Accept: application/json" -H "Content-Type: application/json" -d "{\"email\":\"biblio@example.com\",\"password\":\"password\"}" http://localhost:8000/api/login
```

```bash
curl.exe -X POST -H "Accept: application/json" -H "Content-Type: application/json" -H "Authorization: Bearer VOTRE_JETON" -d "{\"titre\":\"Le Petit Prince\",\"slug\":\"le-petit-prince\",\"auteur\":\"Antoine de Saint-Exupery\",\"annee_publication\":1943,\"nombre_exemplaires\":3,\"genre_id\":1,\"mot_cles\":[1,2]}" http://localhost:8000/api/livres
```

```bash
curl.exe -X POST -H "Accept: application/json" -H "Authorization: Bearer VOTRE_JETON" http://localhost:8000/api/logout
```

La réponse `204` de la déconnexion n'a pas de corps. Ne jamais enregistrer un vrai jeton dans ce fichier.

## Collection Postman

La collection est exportée dans `docs/postman/api-bibliotheque-de-quartier.postman_collection.json` (format Collection v2.1) avec deux variables : `base_url` et `token`.

1. Importer le fichier dans Postman.
2. Lancer « Connexion » : le script de la requête enregistre le jeton dans `{{token}}`.
3. Lancer « Livres », « Créer un livre » et « Déconnexion » sans rien copier.

La valeur de `token` est vide dans le fichier exporté.

## Choix d'architecture

### Pourquoi la ressource principale appartient-elle à l'utilisateur, et que protège la Policy ?

Un livre du catalogue n'est pas un objet anonyme : un membre l'inscrit, le décrit et répond de sa fiche. La colonne `user_id` porte cette responsabilité, et la Policy `LivrePolicy` la traduit en droit : `update` et `delete` ne renvoient `true` que si l'identifiant du membre connecté est celui du propriétaire. Concrètement, elle protège le travail des autres membres : sans elle, n'importe quel porteur de jeton pourrait réécrire le résumé d'un livre, changer son nombre d'exemplaires ou le supprimer du catalogue. La règle est dans la Policy et non dans le contrôleur pour qu'elle reste unique : la Form Request de modification l'appelle dans `authorize()`, et `destroy` l'appelle avec `Gate::authorize`, donc le `403` arrive avant la validation et les deux écritures ne peuvent pas diverger. La lecture, elle, reste publique : consulter le catalogue n'est pas le modifier.

### À quel besoin réel d'un utilisateur de l'API répond le filtre ?

Un lecteur ne cherche pas « tous les livres », il cherche ceux qui l'intéressent : les policiers, ou les livres marqués « Voyage ». Le filtre `?genre=policier` répond au premier besoin, `?mot_cle=voyage` au second, et `?per_page=50` laisse le client choisir la taille de page. Sans filtre, une application mobile devrait télécharger tout le catalogue puis trier sur le téléphone : plus de données, plus de batterie, et un résultat qui ne correspond pas à la demande. Le slug inconnu est refusé par `exists` avec un `422` en français, plutôt que de renvoyer une liste vide qui laisserait croire que le genre n'a aucun livre. La pagination conserve les filtres dans `links.next`, donc « page suivante » ne perd jamais la recherche.

### Quelle requête produirait un problème N+1 sans with(), et comment l'avez-vous évité ?

`GET /api/livres` renvoie pour chaque livre son genre, ses mots-clés et le nom de son propriétaire. Sans `with()`, la Resource lirait ces relations une par une : une requête pour le genre du premier livre, une pour ses mots-clés, une pour son propriétaire, puis la même chose pour chaque livre de la page. Avec 50 livres, cela ferait plus de 150 requêtes SQL pour une seule réponse. `LivreResource` utilise `whenLoaded`, donc les relations ne sont lues que si le contrôleur les a chargées : `index` appelle `with('user', 'genre', 'motCles')`, et `show`, `store` et `update` font le même chargement avant de construire la Resource. `GenreController` et `MotCleController` évitent le même piège avec `withCount`, une seule sous-requête pour tout le catalogue. En développement, `Model::preventLazyLoading(! app()->isProduction())` transforme un oubli en erreur visible au lieu de laisser passer silencieusement les requêtes supplémentaires.
