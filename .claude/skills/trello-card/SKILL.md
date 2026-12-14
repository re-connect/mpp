---
name: trello-card
description: Rédige une carte Trello MPP (titre ETQU/ETQSA/ETQDev, description Contexte/Solution/À noter, étiquettes, tableau et colonne par défaut). À utiliser pour rédiger ou créer un ticket Trello.
---

# Carte Trello MPP

## Titre

Format user story, sans bénéfice, avec rôle collé au préfixe :

```
ETQU, je veux <besoin>      → utilisateur (ETQ Utilisateur)
ETQSA, je veux <besoin>     → super admin (ETQ Super Admin)
ETQDev, je veux <besoin>    → développeur (ETQ Dev)
```

Exemples :
- `ETQU, je veux arriver sur MPP après une connexion par identifiants`
- `ETQSA, je veux exporter les ateliers et les permanences d'un centre`
- `ETQDev, je veux une CI qui tourne sur les PRs`

⚠️ Les titres de PR reprennent le titre du ticket Trello (voir CLAUDE.md § « Titres de PR »).

## Description

Toujours ce format, concis (4-5 lignes max par section) :

```
Contexte : ...
Solution : ...
À noter : ...   (uniquement s'il y a des points à revoir / suites à prévoir)
```

## Étiquettes

- `MPP` : concerne le projet MPP
- `Bug` : bug ou fix
- `Tech` : sujet technique

Ajouter aussi l'auteur comme membre de la carte. Tableau par défaut : `Reconnect - Dev`, colonne `Doing`.
