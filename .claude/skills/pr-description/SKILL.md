---
name: pr-description
description: Rédige le corps d'une PR MPP au format release notes bilingue (EN puis FR). À utiliser pour rédiger ou ouvrir une PR vers main ou dev.
---

# Corps de PR (release notes)

Titres de PR et workflow double PR : voir CLAUDE.md.

Générer la description dans ce format bilingue (EN puis FR), en **retirant au cas par cas les catégories non utilisées**. La ligne `### 🚀 MPP - v2.xx.x` n'est présente que pour les branches release ; la retirer sinon.

```markdown
## Release notes

#### ✨ Improvements
#### 🐛 Bugs
#### ⚡ Performance
#### 🔒 Security
#### 🛠️ Tech


## Notes de version

#### ✨ Améliorations
#### 🐛 Bugs
#### ⚡ Performances
#### 🔒 Sécurité
#### 🛠️ Tech
```

Chaque entrée = une ligne à puce décrivant le changement côté utilisateur. Ne conserver que les sections ayant au moins une entrée.
