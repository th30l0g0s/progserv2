# site4night – Proposition de réduction de la portée

> Proposition soumise à l'enseignant le 04.12.2026, suite au départ de Samuel
> Develey. Projet réalisé seul par Laurent Ernst.
>
> **Validée le 09.12.2026.** Le cahier des charges
> ([`cahier_charges.md`](cahier_charges.md)) a été mis à jour en conséquence.

## 1. Principe

- **Tous les critères obligatoires de la grille du produit final sont
  conservés** (section 8 du cahier des charges), au niveau minimal demandé.
- Ce qui est retiré passe en **fonctionnalités optionnelles**, réalisées
  seulement s'il reste du temps.
- Le modèle de données (MCD, MLD, MPD, `script.sql`) **ne change pas** : les
  colonnes et tables non utilisées restent en place, comme `favorites`
  aujourd'hui.

## 2. Déjà réalisé (au 04.12.2026)

- Cahier des charges, maquette, schéma de la base de données.
- Structure orientée objet (autoloader, `render()`, configuration non
  versionnée).
- Pages publiques : accueil, recherche avec filtres, détail d'un lieu avec avis
  et note moyenne.
- Page privée « Proposer un lieu » (validation client et serveur, protection
  contre les injections SQL et le XSS).

## 3. Ce qui change

| Domaine | Cahier des charges actuel | Proposition |
| --- | --- | --- |
| Profil | Modification du nom d'utilisateur, de l'e-mail, du mot de passe **et de la langue** ; tableau de bord et modification sur deux pages | Une seule page « Mon profil » : affichage + modification du nom d'utilisateur, de l'e-mail et du mot de passe. Langue : cookie uniquement |
| Lieux de l'utilisateur | Modification et suppression de ses lieux | « Mes lieux » avec statut ; **suppression uniquement** (lieu en attente ou refusé). Modification → optionnel |
| Avis | Ajout, modification, suppression | **Ajout et suppression** de son avis. Modification → optionnel |
| Administration | Validation/refus avec motif **et** suppression d'avis | **Validation/refus avec motif** uniquement. Modération des avis → optionnel |
| E-mails | Bienvenue **et** notification de validation/refus | **E-mail de bienvenue** uniquement. Notification → optionnel |
| Multilingue | FR/EN, cookie + préférence dans le profil | FR/EN, **cookie uniquement** |
| Workflow Git | Issues, branches, pull requests, **revues** | Issues, branches, pull requests ; **auto-relecture** avant fusion (pas de relecteur possible seul) |

## 4. Pages après réduction

**Publiques (5, minimum demandé : 2)** – inchangées

1. Accueil ✅
2. Liste et recherche des lieux ✅
3. Détail d'un lieu ✅
4. Inscription
5. Connexion

**Privées (5, minimum demandé : 5)**

1. Mon profil (affichage + modification)
2. Proposer un lieu ✅
3. Mes lieux (statut + suppression)
4. Rédiger un avis
5. _(Administrateur)_ Modération des lieux

Pages retirées : « Modification du profil » (fusionnée avec « Mon profil »),
« Modifier un lieu ».

## 5. Critères obligatoires après réduction

| Critère | Couverture |
| --- | --- |
| ≥ 2 pages publiques / ≥ 5 pages privées | 5 / 5 |
| ≥ 2 langues | Français, anglais |
| Création de compte, connexion, mise à jour du profil, déconnexion | Inscription, Connexion, Mon profil |
| Session maintenue sur toutes les pages | Inchangé |
| ≥ 2 rôles | Utilisateur, administrateur |
| ≥ 2 domaines liés | Utilisateurs, lieux, avis, types, équipements |
| Mots de passe sécurisés | `password_hash` / `password_verify` |
| POO, chargement automatique, configuration BDD dans un fichier | Déjà en place |
| Envoi d'e-mails | E-mail de bienvenue |

## 6. Fonctionnalités optionnelles (nouvel ordre de priorité)

1. Modification de ses avis.
2. E-mail à l'auteur lors de la validation ou du refus d'un lieu.
3. Modification de ses lieux.
4. Suppression d'avis par l'administrateur.
5. Langue préférée enregistrée dans le profil.
6. Favoris.
7. Gestion des utilisateurs par l'administrateur.
8. Autres options du cahier des charges (carte, photos, réinitialisation du mot
   de passe, vérification de l'e-mail, signalement, export GPX, allemand).

## 7. Travail restant (estimation)

| Étape | Avant réduction | Après réduction |
| --- | --- | --- |
| Déploiement Infomaniak (séance 5, pas encore fait) | 2 h | 2 h |
| Multilingue (séance 8) | 4 h | 3 h |
| Authentification, inscription, profil (séance 9) | 6 h | 4 h |
| Mes lieux | 3 h | 1,5 h |
| Avis | 4 h | 2,5 h |
| Modération administrateur | 4 h | 2,5 h |
| E-mails (séance 10) | 3 h | 1,5 h |
| **Total** | **≈ 26 h** | **≈ 17 h** |

Estimations indicatives, hors documentation et tests.

## 8. Questions pour l'enseignant

1. La réduction ci-dessus est-elle acceptable, sachant que tous les critères
   obligatoires restent couverts ?
2. Le minimum de 5 pages privées peut-il aussi être réduit pour un projet
   réalisé seul (par exemple à 4, sans « Mes lieux ») ?
3. L'auto-relecture des pull requests suffit-elle pour le critère « workflow
   Git/GitHub » ?
