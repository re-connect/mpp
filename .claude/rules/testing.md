---
paths:
  - "tests/**/*"
  - "src/DataFixtures/**/*"
  - "phpunit.xml.dist"
---

# Tests

## Lancer les tests

Sur l'hôte, avec la base PostgreSQL de test `mpp_test` (Doctrine ajoute le suffixe `_test` en env `test`).

1. **Préparer la base de test** après une nouvelle migration ou des fixtures modifiées : `php bin/console doctrine:migrations:migrate --env=test -n` puis `make fixture`. Si la base n'existe pas, le rôle `mpp` n'a pas le droit `CREATEDB` : la créer avec `sudo -u postgres createdb -O mpp mpp_test`.
2. Lancer :

```bash
# Suite CI complète : Rector, PHP-CS-Fixer, PHPStan, PHPUnit
make ci

# Tous les tests
make test

# Un fichier ou un dossier
php bin/phpunit tests/Smoke/LoginRedirectionFunctionalTest.php

# Un test précis
php bin/phpunit --filter testFrontendApiCallIsNotStoredAsTargetPath tests/Smoke/LoginRedirectionFunctionalTest.php
```

- **La CI GitHub ne tourne pas sur les PRs** : `.github/workflows/ci.yml` ne se déclenche que sur `master`, qui n'existe pas. Lancer la suite en local avant d'ouvrir une PR.
- Une réponse **500** inattendue dans un test : regarder `var/log/test.log` ; `database "mpp_test" does not exist` = base absente, pas un bug du code.
- L'avertissement PHPUnit sur le bloc `<extensions>` vide de `phpunit.xml.dist` est connu et sans effet.

## Outils

- **PHPUnit 9.5** via `simple-phpunit` (`SYMFONY_PHPUNIT_VERSION` dans `phpunit.xml.dist`) : ⚠️ pas d'attributs PHPUnit 10+ (`#[DataProvider]`), utiliser les annotations (`@dataProvider`).
- **WebTestCase** pour les tests fonctionnels HTTP ; `AuthenticatedTestCase::login($client, $email)` pour se connecter.
- **Fixtures** : Doctrine Fixtures (`src/DataFixtures/`). Repères stables : `admin_user@mail.com` (`ROLE_ADMIN`), `super_admin_user@mail.com` (`ROLE_SUPER_ADMIN`), mot de passe `StrongPassword1!`.
- **Pas de rollback** entre les tests (pas de DAMADoctrineTestBundle) : un test qui écrit en base laisse ses données, recharger les fixtures si besoin.

## Pièges connus (WebTestCase)

- Appeler `self::ensureKernelShutdown()` avant `self::createClient()` dans `setUp()` (cf. `AdminAvailabilityFunctionalTest`).
- **Simuler un appel du client React avec `$client->xmlHttpRequest()`** : un `request()` n'envoie pas `X-Requested-With`, et le firewall ne se comporte pas pareil (ex. URL enregistrée comme page de retour après connexion, cf. `LoginRedirectionFunctionalTest`).
- **Vérifier la redirection** avec `assertResponseRedirects($url)` : sans `followRedirects()`, le client ne suit pas les redirections, une page de connexion renvoie un 302 et non un 200.
- Un test d'utilisateur anonyme (redirection, session) n'a pas besoin de la base : le préférer pour un test de régression simple.
- Le client React n'a quasiment pas de tests (`yarn test` = Jest via CRA) : tester la logique côté API.
