# Journal IA : ETU4881

> **Exemple fictif.** Chaque usage est déclaré, vérifié, et la décision est justifiée.

- **Nom et prénom** : Ralison valimbavaka Hyacinth
- **Numéro d'étudiant** : ETU4881

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 15:45 | Claude | créer POST /reserver | **Modifiée.** mettre l'affichage de la page : liste des reservation, dans une fonction `afficherAccueil()`et ajouter la route POST /reservation | Essaie dans le navigateur ave N1-09 | e0a8417 |
| 2 | 2026-12-18 16:24 | Claude | creer les regles R1 et R2 | **Modifiée.** T2 : R1 (nom, couverts, menu) et R2 (dates, durée) dans src/ValidationSaisie.php | N1-01 à N1-08 | c953106 |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : la validation de date (n° 2). Le cas limite N1-11 a montré qu'elle acceptait une date inexistante. Sans ce jeu d'essai, je ne l'aurais pas vu.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : les paliers de R8. Pour 3 jours, le remboursement est de 50 % ; pour 2 jours, de 0 %. La borne est `>= 3`.
