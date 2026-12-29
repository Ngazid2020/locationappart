# Cadre Scrum — LocationAppart

Ce dossier contient les artefacts Scrum du projet. Le code reste la source de vérité technique ; ici on pilote **quoi** construire, **pourquoi** et **dans quel ordre**.

| Fichier | Rôle |
|---|---|
| [PRODUCT_BACKLOG.md](PRODUCT_BACKLOG.md) | Vision produit + backlog priorisé (user stories, bugs, dette) |
| [sprints/sprint-00-retro.md](sprints/sprint-00-retro.md) | Bilan rétroactif du travail déjà livré (sept.–déc. 2026) |
| [sprints/sprint-01.md](sprints/sprint-01.md) | Sprint en cours : objectif, backlog de sprint, suivi |
| [sprints/_TEMPLATE.md](sprints/_TEMPLATE.md) | Modèle à copier pour chaque nouveau sprint |

---

## 1. Rôles (équipe d'une personne)

Le projet est mené par une seule personne : les trois rôles sont tenus par elle, mais **on les sépare dans le temps** pour garder les bénéfices de Scrum.

| Rôle | Responsabilité | Quand on « porte la casquette » |
|---|---|---|
| **Product Owner** | Ordonne le backlog, rédige les critères d'acceptation, accepte/refuse un incrément | Refinement, Sprint Review |
| **Scrum Master** | Fait respecter le cadre (timebox, DoD, WIP), retire les obstacles | Planning, Rétrospective |
| **Développeur** | Livre un incrément « Done » chaque sprint | Tout le reste du sprint |

> Règle d'or : on ne réordonne pas le backlog **pendant** qu'on code. Une idée nouvelle va dans la section *Inbox* du backlog, elle sera triée au prochain refinement.

## 2. Cadence

- **Durée de sprint : 1 semaine** (lundi → dimanche). Court, adapté à un rythme de développement irrégulier ; on pourra passer à 2 semaines si la vélocité se stabilise.
- **Capacité** : à estimer honnêtement au planning (ex. nombre de soirées disponibles). La vélocité réelle des 3 premiers sprints servira de référence.

| Cérémonie | Quand | Timebox | Sortie |
|---|---|---|---|
| Sprint Planning | Lundi | 30 min | Objectif de sprint + stories sélectionnées dans `sprint-XX.md` |
| Daily (journal) | Chaque session de travail | 5 min | 3 lignes dans le journal du sprint : fait / à faire / bloqué |
| Backlog Refinement | Milieu de sprint | 30 min | Stories du prochain sprint « Ready » et estimées |
| Sprint Review | Dimanche | 20 min | Démo (app lancée), stories acceptées ou renvoyées au backlog |
| Rétrospective | Dimanche, après la review | 15 min | 1 à 2 actions d'amélioration concrètes, reportées au sprint suivant |

## 3. Estimation

Points de story en suite de Fibonacci : **1, 2, 3, 5, 8, 13**.
- 1 = quelques minutes à une heure, sans inconnue.
- 5 = une soirée bien remplie.
- 13 = trop gros → **à découper** avant d'entrer dans un sprint.

## 4. Definition of Ready (DoR)

Une story peut entrer dans un sprint si :
- [ ] Elle est rédigée au format « En tant que… je veux… afin de… » (ou décrit clairement le bug).
- [ ] Elle a des critères d'acceptation vérifiables.
- [ ] Elle est estimée et vaut ≤ 8 points.
- [ ] Ses dépendances sont livrées ou dans le même sprint.

## 5. Definition of Done (DoD)

Une story est « Done » si :
- [ ] Tous les critères d'acceptation sont vérifiés.
- [ ] Des tests automatisés couvrent la règle métier ajoutée ou corrigée (`php artisan test` passe).
- [ ] Le code est formaté (`./vendor/bin/pint`).
- [ ] Aucune donnée factice ni `dd()` / `dump()` restant.
- [ ] Testé manuellement dans le navigateur (front) et/ou dans `/admin` (back-office).
- [ ] Commit(s) au format conventionnel référençant la story : `feat(US-03): ...`, `fix(BUG-02): ...`.
- [ ] Mergé sur `master` (via une branche `us-03-description` puis PR quand la CI existera).

## 6. Flux de travail Git

```
master ─────●───────────●──────────●──
             \         /          /
  us-01-form  ●──●──●─┘          /
                     bug-02-dates ●─┘
```

- Une branche par story : `us-XX-courte-description` ou `bug-XX-...`.
- Messages de commit : `type(ID): résumé`, types : `feat`, `fix`, `refactor`, `test`, `docs`, `chore`.
- Le statut de chaque story est tenu à jour dans `sprint-XX.md` (To Do → In Progress → Review → Done).
