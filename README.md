# Objectif du kata

Workflow de candidature dans une application RH.

## États possibles d'une candidature

- **Draft**
- **Complete**
- **Submitted**
- **Validated**
- **Rejected**

## Règles métier par état

- **Draft** : On peut modifier la candidature, mais pas la soumettre si elle n’est pas complète.
- **Submitted** : Seul un recruteur peut valider ou rejeter.
- **Validated** : Aucun changement n’est possible.
- **Rejected** : Seul un recruteur peut rouvrir la candidature.

## Règles métiers de validation

- Le candidat doit avoir renseigné un **nom** et un **email valide**.
- Le candidat doit avoir **au moins 18 ans**.
- L’email ne doit pas être un **email temporaire**.
- Un **CV** doit être attaché pour soumettre.

## Propriétés de `Candidacy`

- `id`
- `dateOfBirth`
- `email`
- `fullName`
- `?cvFileName`
