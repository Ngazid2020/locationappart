# Sprint 0 — Bilan rétroactif (21/09/2026 → 21/12/2026)

Travail réalisé avant la mise en place formelle de Scrum, reconstitué à partir de l'historique Git (11 commits).

## Livré

| Date | Incrément |
|---|---|
| 21/09 | Installation Laravel 12 + Filament 4, ressource `Property`, images |
| 22/09 | Page d'accueil (Livewire `HomePage`), page de détail `PropertyShow` |
| 23/09 | Système de réservation (modèle `Booking`, ressource admin) ; taille max des images portée à 10 Mo |
| 24/09 | Calcul des nuits et du prix, amélioration UX de la réservation |
| 21/12 | Corrections sémantiques (libellés, vues) |

## Rétrospective

**Ce qui a bien marché**
- Fonctionnalités visibles livrées vite : le parcours de bout en bout (vitrine → demande → admin) existe.
- Le back-office Filament est riche dès le départ.

**À améliorer**
- Aucun test : les bugs BUG-01 à BUG-03 sont passés inaperçus.
- Pas de backlog écrit ni d'objectif par itération, ce qui donne une longue pause (fin septembre → décembre) sans fil conducteur.
- Des commits « fix » successifs sur le même réglage (7320 Ko puis 10320 Ko) : il faut clarifier le besoin avant de coder.
- Messages de commit hétérogènes (`hu`, `Etape 1`, `feat:`…).

**Actions retenues pour le Sprint 1**
1. Adopter la Definition of Done (tests obligatoires sur les règles métier).
2. Format de commit conventionnel `type(ID): ...`.
