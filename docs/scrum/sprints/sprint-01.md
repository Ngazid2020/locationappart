# Sprint 1 — 04/01/2027 → 10/01/2027

## Objectif de sprint

> **Une demande de réservation fiable et exploitable** : le propriétaire reçoit des demandes avec les vraies coordonnées, un prix juste et des dates correctes, le tout couvert par des tests.

## Capacité

- Disponibilité prévue : _à compléter au planning (ex. 4 soirées)_
- Engagement : **44 points** (14 + US-17 + US-18 + US-14 + US-19 + US-20 + US-21, priorisées par le PO ; première estimation, à ajuster après ce sprint)

**Critères d'acceptation US-17**
- Page `/contact` accessible depuis le menu et le pied de page.
- Champs : nom, email, téléphone (facultatif), sujet, message ; validation avec messages en français.
- Le message est enregistré, puis envoyé par email au propriétaire (`MAIL_OWNER_ADDRESS`), avec « Répondre à » = le visiteur.
- Anti-spam : champ piège + 3 envois max / 10 min par IP.
- Admin : liste des messages, badge « non lus », lecture (marque comme lu), répondre, supprimer.

## Backlog de sprint

| ID | Item | Pts | Statut |
|---|---|---|---|
| US-17 | Page Contact (formulaire, email au propriétaire, messages dans l'admin) — _ajoutée par le PO le 30/12_ | 5 | Review |
| US-18 | Coordonnées du propriétaire (nom, email, téléphones multiples, adresse) éditables dans l'admin et affichées sur la page Contact — _ajoutée par le PO le 30/12_ | 3 | Review |
| US-14 | Page `/logements` + logement mis en avant sur l'accueil — _ajoutée par le PO le 30/12_ | 5 | Review |
| US-19 | Thème admin (couleurs, polices locales, navigation FR) + TECH-04 — _ajoutée par le PO le 30/12_ | 4 | Review |
| US-20 | Référencement Google (meta, JSON-LD, sitemap, robots) — _ajoutée par le PO le 30/12_ | 5 | Review |
| US-21 | Site bilingue FR / EN (URL /en, traductions, champs anglais dans l'admin, hreflang) — _ajoutée par le PO le 30/12_ | 8 | Review |
| US-23 | Réservations multiples sur les mêmes dates (plus de blocage) — _décision du PO le 30/12_ | 2 | Review |
| TECH-01 | Factories `Property` / `Booking` + premiers tests (prix, disponibilité) | 5 | To Do |
| ~~BUG-03~~ | ~~Séjours consécutifs refusés à tort~~ — abandonné (US-23) | 0 | Abandonné |
| BUG-02 | Recalculer le prix côté serveur à la soumission | 2 | To Do |
| BUG-01 | Formulaire : nom, email, téléphone, message du voyageur | 3 | To Do |
| BUG-04 | `canAccessPanel()` + création du premier admin | 2 | To Do |

Ordre conseillé : TECH-01 d'abord, car les tests protègent les corrections suivantes. Ensuite BUG-02, BUG-01, BUG-04.

**Si du temps reste :** TECH-04 (locale FR, 1 pt), TECH-05 (README, 1 pt).

## Journal (daily)

| Date | Fait | À faire | Obstacle |
|---|---|---|---|
| | | | |

## Sprint Review

- Stories acceptées :
- Stories renvoyées au backlog :
- Vélocité réalisée : __ / 14 points

## Rétrospective

- Garder :
- Améliorer :
- Action(s) pour le Sprint 2 :
