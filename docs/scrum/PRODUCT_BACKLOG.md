# Product Backlog — LocationAppart

_Dernier refinement : 30/12/2026_

## Vision produit

> Permettre au propriétaire d'un logement de location saisonnière de **recevoir des demandes de réservation fiables en direct** (sans plateforme intermédiaire) depuis un site vitrine élégant, et de **les gérer simplement** depuis un back-office.

**Utilisateurs :**
- **Voyageur** : consulte le logement, vérifie les disponibilités et le prix, envoie une demande de réservation.
- **Propriétaire / administrateur** : gère le contenu du logement, traite les demandes (confirmer, annuler), suit l'occupation.

**Stack :** Laravel 12, Livewire, Filament 4 (back-office `/admin`), Tailwind, SQLite (dev).

## État actuel (déjà livré)

- Fiche logement complète dans l'admin (infos, capacité, équipements, localisation, images principale et galerie).
- Page d'accueil avec le premier logement actif, galerie et recherche de dates.
- Page de détail `/propriete/{slug}` avec calcul des nuits et du prix, contrôle de disponibilité, demande de réservation.
- Gestion des réservations dans l'admin (CRUD, statuts).

---

## Backlog priorisé

Priorité : **P0** = bloquant / risque, **P1** = indispensable au MVP, **P2** = important, **P3** = confort.

### P0 — Fiabilité de la réservation (constatés lors de l'analyse du code)

| ID | Item | Pts | Constat |
|---|---|---|---|
| BUG-01 | Le formulaire de réservation ne recueille pas les coordonnées du voyageur | 3 | `PropertyShow::requestBooking()` enregistre `'Client'` / `client@email.com` en dur : le propriétaire ne peut pas recontacter le voyageur. |
| BUG-02 | Le prix total peut être falsifié côté client | 2 | `$totalPrice` est une propriété publique Livewire, modifiable par le navigateur, puis enregistrée telle quelle. Il faut la recalculer côté serveur au moment de créer la réservation. |
| ~~BUG-03~~ | ~~Deux séjours consécutifs sont refusés à tort~~ — _abandonné le 30/12 : le PO autorise plusieurs réservations sur les mêmes dates (US-23)_ | 0 | `isAvailable()` utilise `check_in <= checkOut` : un départ le 10 bloque une arrivée le 10. Il faut une comparaison stricte `<`. |
| BUG-04 | L'admin est inaccessible en production | 2 | `User` n'implémente pas `FilamentUser::canAccessPanel()`. Hors environnement `local`, Filament refuse l'accès à tout le monde. |
| TECH-01 | Aucun test automatisé | 5 | Seuls les `ExampleTest` existent. Il faut des factories (`Property`, `Booking`) et des tests sur le prix, la disponibilité et la demande de réservation. |

**Critères d'acceptation BUG-01**
- Le formulaire exige nom, email (valide) et téléphone (facultatif) ; un message libre est possible (`notes`).
- Si le visiteur est connecté, les champs sont pré-remplis.
- La réservation enregistrée contient les vraies coordonnées.

**Critères d'acceptation BUG-02**
- `total_price` enregistré = `base_price × nuits`, calculé au moment de la soumission, quelle que soit la valeur envoyée par le client.
- Un test prouve qu'un `totalPrice` modifié est ignoré.

**Critères d'acceptation BUG-03** _(abandonné, conservé pour l'historique)_
- Réservation existante 05→10 : une demande 10→12 est acceptée, une demande 09→12 est refusée.
- Même règle appliquée dans l'admin.

**Critères d'acceptation BUG-04**
- Seuls les utilisateurs autorisés (flag `is_admin` ou liste d'emails dans la config) accèdent à `/admin` en production.
- Une commande ou un seeder permet de créer le premier administrateur.

### P1 — MVP exploitable

| ID | User story | Pts |
|---|---|---|
| US-17 | En tant que **visiteur**, je veux **contacter le propriétaire via une page Contact** afin de poser une question avant de réserver. _(Sprint 1, en revue)_ | 5 |
| US-18 | En tant que **propriétaire**, je veux **saisir mes coordonnées et mes numéros de téléphone dans l'admin** afin que les visiteurs puissent me joindre. _(Sprint 1, en revue)_ | 3 |
| US-14 | En tant que **visiteur**, je veux **voir tous les logements** (page `/logements`) et en tant que **propriétaire** choisir celui **mis en avant sur l'accueil**. _(Sprint 1, en revue — option « logement vedette + liste » choisie par le PO le 30/12)_ | 5 |
| US-19 | En tant que **propriétaire**, je veux une **administration aux couleurs du site** (palette vert / or, polices Inter + Playfair **hébergées localement**, menu organisé en français). _(Sprint 1, en revue)_ | 3 |
| US-20 | En tant que **propriétaire**, je veux que **mon site soit bien référencé sur Google** (titres, descriptions, données structurées, sitemap, robots.txt, admin non indexée). _(Sprint 1, en revue)_ | 5 |
| US-21 | En tant que **visiteur anglophone**, je veux **le site en anglais** (`/en`), avec les contenus des logements traduits depuis l'admin, afin de réserver dans ma langue. _(Sprint 1, en revue — remplace US-16)_ | 8 |
| US-23 | En tant que **visiteur**, je veux **pouvoir demander une réservation même si d'autres personnes ont demandé les mêmes dates** ; le propriétaire choisit laquelle confirmer. _(Sprint 1, en revue)_ | 2 |
| US-01 | En tant que **propriétaire**, je veux **être notifié par email** de chaque nouvelle demande afin d'y répondre vite. | 3 |
| US-02 | En tant que **voyageur**, je veux **recevoir un email** d'accusé de réception, puis de confirmation ou de refus. | 5 |
| US-03 | En tant que **propriétaire**, je veux **confirmer ou annuler une demande en un clic** dans la liste des réservations (les dates `confirmed_at` / `cancelled_at` sont remplies automatiquement). | 3 |
| ~~US-04~~ | ~~En tant que **propriétaire**, je veux que l'admin **m'empêche de créer une réservation qui chevauche** une réservation existante.~~ — _abandonné le 30/12 (US-23)_ | 0 |
| US-05 | En tant que **voyageur**, je veux **voir les dates déjà réservées** dans un calendrier afin de ne pas choisir une période indisponible. | 8 |
| TECH-02 | Statuts de réservation en `enum` PHP (`BookingStatus`) au lieu de chaînes répétées. | 2 |
| TECH-03 | Intégration continue GitHub Actions : tests + Pint sur chaque push / PR. | 3 |
| TECH-04 | Passer l'application en français (`APP_LOCALE=fr`). _(fait au Sprint 1 avec US-19)_ | 1 |
| TECH-05 | Remplacer le README Laravel par défaut (installation, lancement, accès admin). | 1 |

### P2 — Valeur ajoutée

| ID | User story | Pts |
|---|---|---|
| US-06 | En tant que **propriétaire**, je veux un **tableau de bord** (taux d'occupation, revenus du mois, demandes en attente). | 5 |
| US-07 | En tant que **propriétaire**, je veux **bloquer des dates** (entretien, usage personnel) sans créer de fausse réservation. | 5 |
| US-08 | En tant que **propriétaire**, je veux des **tarifs saisonniers** (haute / basse saison, prix week-end). | 8 |
| US-09 | En tant que **propriétaire**, je veux définir une **durée minimale de séjour**. | 2 |
| US-10 | En tant que **voyageur**, je veux voir **l'emplacement sur une carte** (latitude / longitude déjà saisies). | 3 |
| US-11 | En tant que **propriétaire**, je veux que **le slug ne change pas** quand je renomme le logement afin de ne pas casser les liens partagés. | 1 |
| ~~TECH-06~~ | ~~Protéger contre la double réservation simultanée (transaction + verrou lors de la création).~~ — _abandonné le 30/12 (US-23)_ | 0 |
| TECH-07 | Préparer le déploiement (base de production, `storage:link`, file d'attente pour les emails, sauvegardes). | 5 |

### P3 — Plus tard / à arbitrer par le PO

| ID | Idée | Pts |
|---|---|---|
| US-12 | Paiement d'un acompte en ligne (Stripe). | 13 → à découper |
| US-13 | Synchronisation iCal avec Airbnb / Booking.com. | 8 |
| US-15 | Avis des voyageurs. | 5 |

### Questions ouvertes pour le Product Owner

1. ~~**Un seul logement ou plusieurs ?**~~ Tranché le 30/12 : plusieurs logements, avec un logement vedette sur l'accueil et une page de liste (US-14). Le catalogue avec recherche par dates reste une évolution possible.
2. **Paiement en ligne ou réservation sur demande ?** Aujourd'hui, c'est une demande validée manuellement. À garder pour le MVP ?
3. **Comptes voyageurs ?** Le code prévoit `user_id`, mais il n'existe aucune inscription côté front. Voulez-vous une réservation sans compte (recommandé pour le MVP) ?

---

## Inbox (idées non triées)

_Ajouter ici toute idée survenue pendant un sprint. Elle sera triée au prochain refinement._

-
