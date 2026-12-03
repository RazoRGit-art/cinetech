# CinéTech

Catalogue de films en Symfony 8 (EPSI Toulouse, B2 : module PHP Symfony et Maintenance applicative).

- **v1.0.1** : socle sécurisé (authentification, verrouillage `ROLE_ADMIN`, avis liés au compte, module Legacy fiabilisé, dépendances à jour).
- **v1.1.0** : **Watchlist personnelle** (statut à voir / en cours / vu, note perso, taux de complétion et temps restant), filtre par note minimale.

## Prérequis

| Outil | Version |
|---|---|
| PHP | 8.4 ou plus, avec `pdo_mysql`, `intl`, `mbstring`, `ctype`, `iconv` |
| Composer | 2.x |
| MySQL | 8.x (Laragon, XAMPP, WAMP ou Docker) |
| Symfony CLI | optionnel (sinon `php -S` ou `php bin/console`) |

## Installation

```bash
git clone https://github.com/RazoRGit-art/cinetech.git
cd cinetech
composer install
```

### Clé secrète de l'application

Aucun secret n'est versionné. Générez votre propre `APP_SECRET` dans `.env.local` (fichier ignoré par Git) :

```bash
php -r "file_put_contents('.env.local', 'APP_SECRET='.bin2hex(random_bytes(16)).PHP_EOL, FILE_APPEND);"
```

### Base de données

Par défaut, `.env` pointe vers `mysql://root:@127.0.0.1:3306/cinetech` (utilisateur `root` sans mot de passe).
Si vos identifiants MySQL sont différents, créez un fichier `.env.local` (jamais commité) :

```dotenv
DATABASE_URL="mysql://UTILISATEUR:MOT_DE_PASSE@127.0.0.1:3306/cinetech?serverVersion=8.0.32&charset=utf8mb4"
```

Puis créez la base, exécutez les migrations et chargez le jeu d'essai :

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate -n
php bin/console doctrine:fixtures:load -n
```

### Lancer l'application

```bash
symfony serve -d
# ou, sans Symfony CLI :
php -S 127.0.0.1:8000 -t public
```

Ouvrir http://127.0.0.1:8000

## Comptes de test

Créés par les fixtures (mots de passe hachés en base) :

| Rôle | Email | Mot de passe |
|---|---|---|
| `ROLE_ADMIN` | `admin@cinetech.fr` | `admin123` |
| `ROLE_USER` | `user@cinetech.fr` | `user123` |

## Tests

La suite tourne sur une base dédiée `cinetech_test` (suffixe `_test` ajouté automatiquement). À préparer une fois :

```bash
php bin/console doctrine:database:create --env=test
php bin/console doctrine:migrations:migrate -n --env=test
php bin/console doctrine:fixtures:load -n --env=test
```

Puis :

```bash
php bin/phpunit
```

Attendu : `OK (33 tests, …)`. Si un test fonctionnel s'arrête en cours de route, rechargez les fixtures de test (commande ci-dessus).

Audit des dépendances :

```bash
composer audit
```

## Fonctionnalités et routes clés

| Route | Accès | Rôle |
|---|---|---|
| `/catalogue` (`?note=4`) | public | Catalogue, filtres par catégorie et note minimale |
| `/catalogue/{id}` | public | Fiche film et avis ; publication d'avis si connecté |
| `/catalogue/nouveau`, `/catalogue/{id}/modifier`, `/category` | `ROLE_ADMIN` | Gestion des films et des catégories |
| `/watchlist` | `ROLE_USER` | Watchlist personnelle (propriétaire uniquement, voter) |
| `/legacy/rapport` | public | Rapport du module Legacy (billetterie, moyennes) |
| `/login`, `/register`, `/logout` | public | Authentification |

## Sécurité (OWASP)

- **Validation** : `#[Assert\…]` sur les entités, formulaires Symfony avec jeton CSRF.
- **Contrôle d'accès** : `#[IsGranted('ROLE_ADMIN')]`, `#[IsGranted('ROLE_USER')]` et `WatchlistItemVoter` (anti-IDOR : 403 sur la ressource d'un autre).
- **CSRF** : toutes les suppressions en POST avec jeton ; GET → 405.
- **XSS** : échappement automatique Twig (aucun `|raw` sur une donnée utilisateur).

## Organisation Git

- `main` : version stable livrée ; `develop` : intégration.
- Une branche par ticket (`feature/…`, `fix/issue-XX-…`), intégrée par Pull Request avec `Closes #XX`.
- Commits au format Conventional Commits (`feat`, `fix`, `test`, `docs`, `chore`).
- Suivi des tickets : onglet Issues (labels `type:*`, `sev:*`, `prio:*`, milestones `v1.0.1`, `v1.1.0`, `v2.0.0`). Procédure TMA : voir [`maintenance.md`](maintenance.md).

## Bonus

Deux easter eggs se cachent dans l'interface : essayez le code Konami, ou tapez `snake` sur n'importe quelle page.
