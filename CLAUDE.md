# MPP - Ma petite permanence

PWA de saisie des permanences et des ateliers des intervenants Reconnect, par centre, avec une admin pour les listes de référence et les exports. Repo GitHub : `re-connect/mpp`.

## Stack

- **Backend** : PHP ≥ 8.2 (8.3 en local et en CI), Symfony 7.0, API Platform 3.3, Doctrine ORM
- **Base de données** : PostgreSQL 16
- **Frontend** : client React 18 séparé (`client/`, Create React App) avec TypeScript 5.0, MUI 5, Formik, axios, react-router 6 ; admin EasyAdmin 4.10 (Twig)
- **Qualité** : PHPStan (niveau 7), Rector, PHP-CS-Fixer
- **Tests** : PHPUnit 9.5 (`simple-phpunit`, sur l'hôte avec la base `mpp_test`, voir la règle `testing.md`), WebTestCase, Doctrine Fixtures
- **Déploiement** : Deployer
- **Outils** : Composer, Yarn, Git, Symfony CLI

## Règles détaillées (`.claude/rules/`)

- Toujours chargée : `code-comments.md` (commentaires en anglais)
- Chargée à la lecture d'un fichier concerné : `testing.md` (`tests/`, `src/DataFixtures/`)

⚠️ Ce chargement automatique ne se déclenche qu'à l'ouverture d'un fichier avec l'outil de lecture : un `grep`, `cat` ou `sed` lancé en shell le court-circuite. Lire les fichiers avec l'outil de lecture plutôt que de les parcourir en shell (le shell reste bon pour chercher une occurrence, pas pour comprendre un fichier).

## Skills (`.claude/skills/`)

`trello-card`, `pr-description` : chargés à la demande (`/<nom>` ou selon la description).

## Environnements

Local sans Docker : back avec `symfony serve` (https://127.0.0.1:8000), front avec `cd client && yarn start` (https://localhost:3000, URL de l'API dans `client/.env.local`). ⚠️ Front et API sont sur deux domaines : tout header ajouté aux appels axios (`client/src/Services/requests.tsx`) doit être autorisé dans `config/packages/nelmio_cors.yaml`, et front et back sont alors à déployer ensemble.

Serveurs : `preprod` (branche `dev`) et `prod` (branche `main`), déployés avec Deployer (`deploy.php`).

## Commandes

Tout passe par le **Makefile**. Les commandes Symfony tournent sur l'hôte (`symfony console …` ou `php bin/console …`).

```bash
make cs          # rector + php-cs-fixer + phpstan
make stan        # PHPStan (phpstan.neon.dist, analyse src/)
make rector      # Rector
make fix         # PHP-CS-Fixer (src/ + tests/)
make test        # PHPUnit (tests/)
make fixture     # fixtures de la base de test
make ci          # rector + php-cs-fixer + phpstan + tests

symfony console doctrine:migrations:diff      # génère depuis le diff entités <-> BDD
symfony console doctrine:migrations:migrate   # applique
symfony console doctrine:schema:validate      # vérifie l'alignement
```

## Commandes réservées à l'utilisateur

Ne jamais les lancer, fournir la commande :
- BDD (lecture seule comprise) : `psql`, `sudo -u postgres …`, `doctrine:*`
- CI, qualité, build, déploiement (sauf demande explicite) : `ci`, `cs`, `stan`, `rector`, `fix`, `test`, `fixture`, `deploy-*`, `yarn build`

## Git

- Branches pérennes : `main` (production) et `dev` (intégration, déployée en preprod, peut être en avance sur `main`)
- Toute nouvelle branche part de `main`, jamais de `dev`, y compris pour Dependabot

### Titres de PR

- Vers `dev` : `<titre du ticket Trello>`
- Vers la branche de release : `:package: <titre du ticket Trello>`
- Release vers `main` : `🚀 Release/x.x.x`
- Merge back (`main` → `dev`) : `🔙 Release/x.x.x - Merge back`

Titres Trello et corps de PR bilingue : skills `trello-card` et `pr-description`.

### Fin de feature

- Quand j'ai fini une feature : proposer les titres des deux PRs (`dev` + release) et la description bilingue

## Standards PHP

- PSR-12
- Exceptions métier explicites avec messages clairs
- PHPStan : code conforme au niveau de `phpstan.neon.dist` ; pas de `@phpstan-ignore` sauf si c'est inévitable, avec un commentaire qui explique pourquoi ; éviter `mixed`, les `array` non typés et les retours implicitement nullable ; signaler tout warning probable
- Rector : syntaxe PHP 8 moderne (match, named arguments, enums), pas de code que Rector réécrirait
- API Platform : groupes de sérialisation `<entité>:read` / `<entité>:write`, reportés dans les types du client (`client/src/Types/`)
- Accès : `^/api` authentifié, `^/admin` `ROLE_ADMIN` ; les utilisateurs ne sont pas rattachés à un centre, toute restriction passe par une règle `security` sur l'opération
- Validation des entrées via Symfony Validator

## Tests

- Proposer les tests unitaires et fonctionnels pertinents pour couvrir la feature, avec fixtures et données réalistes.
- Tout bug corrigé a son test de régression.
