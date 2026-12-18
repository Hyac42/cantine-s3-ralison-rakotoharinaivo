# Journal de travail : ETU4881

> **Exemple fictif**, rempli pour montrer le niveau attendu. Les noms, les numéros et les hash sont inventés.

- **Nom et prénom** : Ralison Valimbavaka Hyacinth
- **Numéro d'étudiant** : ETU4881
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/Hyac42/cantine-s3-ralison-rakotoharinaivo
- **Binôme** : Rakotoharinaivo Iriantsoa Princis Prudence (ETU4653)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 14:56 | Dépôt public créé, premier commit « Projet de départ » | 89bad79 | Page d'accueil affichée | Princis a cloné le dépôt et lancé la page : il voit la même liste de 10 réservations |
| 2026-12-21 14:05 | T1 : route `POST /reserver`, enregistrement avec montant 0, message de succès ou d'erreur | e0a8417 | N1-09 (la réservation acceptée apparaît dans la liste) | Relu par Princis : il a vu que j'avais mis `date('Y-m-d')` pour la date du jour. Remplacé par le champ `date_jour` du formulaire. |
| 2026-12-21 16:24 | T2 : R1 (nom, couverts, menu) et R2 (dates, durée) | c953106 | N1-01 à N1-08, N1-10, N1-12, N1-13, N1-14 | Relu par Princis, qui a testé N1-11 : `2026-02-30` était accepté. À corriger. |


## Difficultés rencontrées

- **Date du jour.** J'avais écrit `date('Y-m-d')` et mes cas du 2 mars donnaient des résultats faux le jour de la séance. Cause : l'horloge du serveur n'est pas la date des jeux d'essai. Solution : lire `date_jour` dans le formulaire.
- **Date inexistante.** `DateTime::createFromFormat` accepte `2026-02-30` et la transforme en 2 mars. Solution : reformater la date obtenue et la comparer au texte saisi.
- **Annulation d'une réservation commencée.** J'avais oublié le cas d'un écart négatif. Le cas N2-17 de Miora l'a révélé.

## Apprentissages

Un jeu d'essai de limite (le 30 février, l'écart négatif) trouve des erreurs qu'un cas « normal » ne montre jamais. J'ai aussi compris pourquoi on garde la ligne annulée : le montant d'origine et la date d'annulation restent disponibles.
