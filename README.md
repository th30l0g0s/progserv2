# site4night

> Application web PHP réalisée dans le cadre du cours
> [_Programmation serveur 2 (ProgServ2)_](https://github.com/heig-vd-progserv-course/heig-vd-progserv2-course)
> à la [HEIG-VD](https://heig-vd.ch/), année académique 2026-2027.

**site4night** permet à une communauté de voyageurs de **référencer, rechercher
et évaluer des lieux où passer la nuit** en Suisse : en tente, en véhicule 4x4
aménagé ou en camping-car. Chaque lieu indique les types d'hébergement adaptés,
les équipements disponibles (eau, toilettes, feu, électricité) et son accès
(route goudronnée, piste, sentier). Les lieux proposés sont validés par un
administrateur avant d'être publiés.

Ce document décrit **comment lancer le projet**, **comment il est organisé** et,
étape par étape, **tout ce qui a été réalisé** (avec les raisons des choix).
Il est mis à jour à la fin de chaque étape.

## Table des matières

- [Documents du projet](#documents-du-projet)
- [Règle du projet : uniquement ce qui est enseigné](#règle-du-projet--uniquement-ce-qui-est-enseigné)
- [Lancer le projet en local](#lancer-le-projet-en-local)
- [Structure du projet](#structure-du-projet)
- [Fonctionnement d'une page](#fonctionnement-dune-page)
- [Journal des étapes](#journal-des-étapes)
- [Questions ouvertes à poser au professeur](#questions-ouvertes-à-poser-au-professeur)
- [Utilisation de l'intelligence artificielle](#utilisation-de-lintelligence-artificielle)

## Documents du projet

| Document                                                     | Contenu                                                        |
| ------------------------------------------------------------ | -------------------------------------------------------------- |
| [`cahier_charges.md`](cahier_charges.md)                     | Cahier des charges : fonctionnalités, pages, rôles, données    |
| [`docs/maquette.md`](docs/maquette.md)                       | Lien vers la maquette Figma et correspondance des écrans       |
| [`docs/mcd_site4night.drawio.svg`](docs/mcd_site4night.drawio.svg) | Modèle conceptuel de données (MCD)                       |
| [`docs/mld_site4night.drawio.svg`](docs/mld_site4night.drawio.svg) | Modèle logique de données (MLD)                          |
| [`docs/mpd_site4night.drawio.svg`](docs/mpd_site4night.drawio.svg) | Modèle physique de données (MPD)                         |
| [`src/db/script.sql`](src/db/script.sql)                     | Script de création de la base de données et données de test    |
| [`docs/WORKFLOW.md`](docs/WORKFLOW.md)                       | Procédure Git/GitHub suivie pour chaque tâche                  |
| [`README_template.md`](README_template.md)                   | README d'origine du modèle du cours (Docker, phpMyAdmin, etc.) |

## Règle du projet : uniquement ce qui est enseigné

Le projet ne doit utiliser **que du code, des fonctions PHP, des bibliothèques
et des technologies enseignés dans le cours**
([dépôt du cours](https://github.com/heig-vd-progserv-course/heig-vd-progserv2-course)),
sauf exception demandée en direct au professeur.

Concrètement, le code reprend la structure et le style des exemples et des
solutions du cours. Ce qui n'est pas enseigné est soit évité, soit noté dans la
section [Questions ouvertes](#questions-ouvertes-à-poser-au-professeur) en
attendant l'accord du professeur.

## Lancer le projet en local

Prérequis : Docker Desktop et Visual Studio Code (voir
[`README_template.md`](README_template.md) pour le détail de l'environnement du
cours).

1. **Démarrer les services** dans un terminal, à la racine du projet :

   ```bash
   docker compose up
   ```

   | Service    | Adresse                 | Rôle                                  |
   | ---------- | ----------------------- | ------------------------------------- |
   | Apache/PHP | <http://localhost:8080> | Serveur web qui exécute le PHP        |
   | phpMyAdmin | <http://localhost:9090> | Interface web pour gérer la base      |
   | Mailpit    | <http://localhost:8025> | Boîte de réception des e-mails de test |
   | MariaDB    | port 3306               | Base de données                       |

2. **Créer la configuration de la base de données** : copier
   `config/database.ini.example` en `config/database.ini`. Les valeurs par
   défaut fonctionnent avec Docker. Ce fichier contient des mots de passe : il
   est ignoré par Git et ne doit jamais être versionné.

   ```bash
   cp config/database.ini.example config/database.ini
   ```

3. **Créer les tables** : ouvrir phpMyAdmin, sélectionner la base
   `my_database`, onglet _SQL_, coller le contenu de
   [`src/db/script.sql`](src/db/script.sql) et exécuter. Le script peut être
   relancé : il supprime puis recrée toutes les tables (les données sont
   perdues). Il crée aussi deux comptes de test (un administrateur et un
   utilisateur), dont les mots de passe sont indiqués en commentaire dans le
   script.

4. **Ouvrir l'application** : <http://localhost:8080/public/>

   Apache sert la racine du projet ; c'est pour cela que l'adresse contient
   `/public/`. Seul ce dossier contient des pages destinées au navigateur.

## Structure du projet

```text
progserv2/
├── components/               Parties d'interface réutilisables (chapitre 5)
│   ├── head.php              <head> : encodage, titre, description, CSS
│   ├── header.php            En-tête et menu de navigation
│   ├── footer.php            Pied de page (avec l'avertissement légal)
│   └── spot-card.php         Carte résumant un lieu
├── config/
│   ├── database.ini.example  Modèle de configuration (versionné)
│   └── database.ini          Vraie configuration (NON versionnée)
├── docs/                     Maquette, diagrammes MCD/MLD/MPD, workflow Git
├── public/                   Seul dossier destiné au navigateur
│   ├── css/styles.css        Feuille de style
│   └── index.php             Page d'accueil
├── src/
│   ├── classes/              Classes PHP (une classe par fichier)
│   │   ├── Database.php
│   │   ├── DatabaseInterface.php
│   │   └── Spots/            Namespace `Spots` : tout ce qui concerne les lieux
│   │       ├── Spot.php
│   │       ├── SpotsManager.php
│   │       └── SpotsManagerInterface.php
│   ├── db/script.sql         Création de la base + données de test
│   └── utils/
│       ├── autoloader.php    Chargement automatique des classes
│       └── functions.php     Fonction render() pour afficher les composants
├── cahier_charges.md
├── compose.yaml              Services Docker du cours
└── README.md                 Ce document
```

Règles d'organisation :

- **`public/`** contient uniquement les pages que l'on ouvre dans le navigateur.
- **`src/`** et **`components/`** contiennent du code qui est seulement
  **inclus** par les pages, jamais appelé directement.
- **`config/`** contient les informations sensibles (mots de passe).
- Le code est écrit en anglais, les commentaires en français (convention du
  cours).

## Fonctionnement d'une page

Exemple avec la page d'accueil [`public/index.php`](public/index.php) :

```text
Navigateur ──► public/index.php
                 │
                 ├─ require src/utils/autoloader.php   → active le chargement automatique
                 ├─ require src/utils/functions.php     → rend render() disponible
                 │
                 ├─ new SpotsManager()                 → l'autoloader charge
                 │     │                                  src/classes/Spots/SpotsManager.php
                 │     └─ new Database()               → lit config/database.ini
                 │                                       et se connecte à MariaDB (PDO)
                 │
                 ├─ getPublishedSpots()                → requête préparée SELECT …
                 │                                       → tableau d'objets Spot
                 │
                 └─ HTML : render('head'), render('header'),
                           render('spot-card') pour chaque lieu, render('footer')
```

## Journal des étapes

### Étape 1 – Cahier des charges (séance 2, 19.11.2026)

**Objectif :** décrire précisément l'application avant de la programmer.

**Réalisé :** [`cahier_charges.md`](cahier_charges.md), qui contient :

- le contexte, l'objectif et le public cible ;
- un avertissement légal : l'application ne garantit pas qu'il est permis de
  dormir sur un lieu ; chaque fiche le rappelle ;
- les **3 rôles** : visiteur, utilisateur, administrateur ;
- les **fonctionnalités** : comptes, lieux, avis, administration, e-mails,
  multilingue (français/anglais) ;
- les **12 pages** prévues : 5 publiques, 7 privées ;
- le modèle de données, les contraintes techniques et la planification ;
- un tableau de correspondance avec la grille d'évaluation du cours ;
- les fonctionnalités optionnelles, par ordre de priorité.

**Décision importante :** le projet est réalisé seul après le départ du second
membre de l'équipe (accord du corps enseignant). La portée a été réduite : les
favoris et la gestion des utilisateurs sont devenus optionnels.

**Workflow Git :** [`docs/WORKFLOW.md`](docs/WORKFLOW.md) décrit la procédure
suivie pour chaque tâche : issue → branche → commits → pull request → fusion.

### Étape 2 – Maquette de l'interface (séance 3, 19.11.2026)

**Objectif :** dessiner les écrans avant de les coder.

**Réalisé :** une maquette haute fidélité dans Figma (lien dans
[`docs/maquette.md`](docs/maquette.md)), avec :

- les composants communs : en-têtes (visiteur, utilisateur, admin), pied de
  page, carte de lieu ;
- les écrans 01 à 05 (pages publiques) et 06 à 12 (pages privées) ;
- les éléments optionnels clairement marqués comme tels.

[`docs/maquette.md`](docs/maquette.md) fait le lien entre chaque écran et la
section correspondante du cahier des charges.

### Étape 3 – Base de données (séance 4, 20.11.2026)

**Objectif :** concevoir la base de données puis l'écrire en SQL.

**Réalisé :**

- les trois diagrammes, du plus abstrait au plus concret : MCD (entités et
  associations), MLD (tables et clés), MPD (types MariaDB) ;
- le script [`src/db/script.sql`](src/db/script.sql), qui crée les 10 tables et
  insère les données de référence et de test.

**Tables principales :**

| Table                                      | Rôle                                                         |
| ------------------------------------------ | ------------------------------------------------------------ |
| `users`                                    | Comptes (rôle `user` ou `admin`, langue `fr` ou `en`)        |
| `spots`                                    | Lieux (statut `pending`, `published` ou `refused`)           |
| `reviews`                                  | Avis : note de 1 à 5, un seul avis par utilisateur et par lieu |
| `cantons`, `access_types`                  | Listes fixes (26 cantons ; route, piste, sentier)            |
| `accommodation_types`, `amenities`         | Listes fixes (tente, 4x4, camping-car ; eau, toilettes…)     |
| `spot_accommodation_types`, `spot_amenities` | Liens plusieurs-à-plusieurs entre les lieux et ces listes  |
| `favorites`                                | Favoris (fonctionnalité optionnelle)                         |

**Choix expliqués :**

- **Seul le code** des types et des équipements est stocké (`tent`, `water`…).
  Le libellé affiché sera traduit dans les fichiers de langue (étape i18n).
- La base protège elle-même la cohérence des données grâce à des contraintes
  `CHECK` : une note est comprise entre 1 et 5, des coordonnées GPS restent dans
  les bornes, et un lieu refusé a forcément un motif.
- **Suppressions :** supprimer un lieu supprime ses avis (`CASCADE`). Supprimer
  un utilisateur conserve ses lieux, mais sans auteur (`SET NULL`). Un canton
  ou un type encore utilisé ne peut pas être supprimé (`RESTRICT`).
- **La note moyenne n'est pas stockée.** Elle est calculée à partir des avis,
  pour ne jamais être désynchronisée.

### Étape 4 – Structure du code et programmation orientée objet (séance 6, 02.12.2026)

**Objectif :** poser les fondations du code PHP orienté objet sur lesquelles
toutes les pages seront construites. Branche Git : `feature/poo`.

**Source :** la structure reprend la solution de l'exercice 1 du chapitre 4 du
cours (bases de données) et les exemples du chapitre 5 (réutiliser des parties
d'interface).

#### 4.1 Configuration de la base de données

- [`config/database.ini.example`](config/database.ini.example) : modèle versionné
  avec les valeurs de Docker.
- `config/database.ini` : la vraie configuration, créée en copiant le modèle.
- [`.gitignore`](.gitignore) : ajout de `config/database.ini`.

**Pourquoi :** le cahier des charges exige que les identifiants de connexion
soient dans un fichier de configuration **non versionné**. Ainsi, le mot de
passe de production (Infomaniak) ne se retrouvera jamais sur GitHub. Le fichier
`.example` montre quelles clés remplir.

#### 4.2 Chargement automatique des classes

[`src/utils/autoloader.php`](src/utils/autoloader.php) enregistre une fonction
avec `spl_autoload_register()`. La première fois qu'une page utilise une classe
inconnue, par exemple `new SpotsManager()`, PHP appelle cette fonction :

1. le nom complet de la classe, `Spots\SpotsManager`, devient `Spots/SpotsManager` ;
2. la fonction construit le chemin `src/classes/Spots/SpotsManager.php` ;
3. si ce fichier existe, elle l'inclut.

**Pourquoi :** il n'y a plus besoin d'écrire un `require` par classe dans chaque
page. Le namespace (`Spots`) correspond au dossier, ce qui range les classes
par domaine. Ce mécanisme est exigé par le cahier des charges (§ 7).

#### 4.3 Connexion à la base de données

- [`src/classes/DatabaseInterface.php`](src/classes/DatabaseInterface.php) : contrat
  avec une seule méthode, `getPdo()`.
- [`src/classes/Database.php`](src/classes/Database.php) : le constructeur lit
  `config/database.ini` avec `parse_ini_file()`, puis ouvre une connexion
  **PDO** vers MariaDB en `utf8mb4` (accents et caractères spéciaux). Si le
  fichier est absent ou illisible, une `Exception` explique le problème.

Différence avec la solution du cours : le cours crée la base et les tables dans
le constructeur. Ici, ce n'est pas nécessaire, car elles sont créées par
`src/db/script.sql`.

#### 4.4 Les lieux : `Spot`, `SpotsManager` et son interface

- [`src/classes/Spots/Spot.php`](src/classes/Spots/Spot.php) : un objet `Spot`
  représente une ligne de la table `spots`.
  - Ses propriétés sont **privées** (encapsulation) et lisibles par des
    **getters** (`getName()`, `getAltitude()`, `isFree()`…).
  - Des constantes nomment les statuts possibles (`Spot::STATUS_PUBLISHED`…),
    pour éviter les fautes de frappe dans les chaînes.
  - La validation des données sera ajoutée avec le formulaire « Proposer un
    lieu », comme dans la classe `Tool` du cours.
- [`src/classes/Spots/SpotsManagerInterface.php`](src/classes/Spots/SpotsManagerInterface.php) :
  liste les opérations disponibles sur les lieux.
- [`src/classes/Spots/SpotsManager.php`](src/classes/Spots/SpotsManager.php) :
  fait le lien avec la base de données.
  - `getPublishedSpots()` : renvoie les lieux publiés, les plus récents
    d'abord.
  - `getSpotById($id)` : renvoie un lieu, ou `null` s'il n'existe pas.
  - Une méthode privée `createSpot()` transforme une ligne SQL (tableau
    associatif) en objet `Spot`. Elle est utilisée par les deux méthodes
    ci-dessus pour ne pas répéter le code.

**Sécurité :** toutes les requêtes sont **préparées** et les valeurs sont liées
avec `bindValue()`. Une saisie de l'utilisateur ne peut donc pas modifier la
requête SQL (protection contre l'injection SQL).

#### 4.5 Composants d'interface

[`src/utils/functions.php`](src/utils/functions.php) contient la fonction
`render()` du cours :

```php
render('spot-card', ['spot' => $spot]);
```

Cet appel inclut `components/spot-card.php`. La fonction `extract()` transforme
la clé `'spot'` du tableau en variable `$spot` utilisable dans le composant.

Composants créés dans [`components/`](components/) :

| Composant       | Contenu                                                                    |
| --------------- | -------------------------------------------------------------------------- |
| `head.php`      | Encodage, adaptation mobile, feuille de style, `$title` et `$description`  |
| `header.php`    | Logo et menu : Accueil, Lieux, Connexion, Inscription                      |
| `footer.php`    | Mention du cours et avertissement légal                                    |
| `spot-card.php` | Nom du lieu (lien vers sa fiche), canton, altitude, gratuit ou payant      |

**Pourquoi :** l'en-tête et le pied de page sont écrits une seule fois et
réutilisés sur toutes les pages (objectif du chapitre 5).

**Sécurité :** toute donnée affichée passe par `htmlspecialchars()`. Si un lieu
s'appelle `<script>…</script>`, le navigateur affiche ce texte au lieu de
l'exécuter (protection contre le XSS).

#### 4.6 Page d'accueil

[`public/index.php`](public/index.php) remplace la page de démonstration du
modèle du cours. Elle affiche :

- une présentation du concept et un bouton « Rechercher un lieu » ;
- la liste des lieux publiés sous forme de cartes, ou un message s'il n'y en a
  aucun.

[`public/css/styles.css`](public/css/styles.css) contient un style de base
écrit en CSS simple, avec des couleurs regroupées en variables et une grille de
cartes qui s'adapte à la largeur de l'écran. Il reste à l'aligner sur la
maquette Figma.

#### 4.7 Corrections pour respecter la règle du cours

Une première version utilisait des éléments absents du cours. Elle a été
réécrite. Ont été retirés :

- `declare(strict_types=1)`, les types combinés (`string|int`), la promotion
  des propriétés dans le constructeur et les arguments nommés ;
- une connexion « statique » partagée et des options PDO (`PDO::ATTR_…`) ;
- une fonction `e()` raccourcie : on utilise `htmlspecialchars()` directement ;
- les requêtes avec `JOIN`, `GROUP BY`, `AVG()` et `LIMIT`. En conséquence,
  la note moyenne n'est pas encore affichée et l'accueil montre tous les lieux
  publiés (voir les [questions ouvertes](#questions-ouvertes-à-poser-au-professeur)).

#### 4.8 Tests effectués

- Vérification de la syntaxe de tous les fichiers PHP (`php -l`) : aucune
  erreur.
- Test sans base de données : l'autoloader trouve `Database`,
  `Spots\SpotsManager` et `Spots\SpotsManagerInterface`. Le composant
  `spot-card` s'affiche correctement, et un nom contenant du HTML est bien
  échappé.
- **Pas encore fait :** test de la page complète avec la base, car Docker
  n'était pas démarré. Procédure : [Lancer le projet en local](#lancer-le-projet-en-local),
  puis vérifier que les 3 lieux publiés du script de test s'affichent (Col du
  Mollendruz, Lac de Tseuzier, Col des Mosses).

#### 4.9 Limites connues à ce stade

- Les liens du menu et des cartes (`spots.php`, `spot.php`, `login.php`,
  `register.php`) mènent à des pages qui n'existent pas encore.
- Le dossier `componets/` (faute de frappe, fichiers vides) n'est plus utilisé.
  Il est remplacé par `components/` et peut être supprimé.

## Questions ouvertes à poser au professeur

| #   | Question                                                                                                                      | Impact                                                       |
| --- | ----------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------ |
| 1   | La protection **CSRF** est promise dans le cahier des charges (§ 7) mais n'est pas enseignée : peut-on l'ajouter ?            | Sinon, retirer la mention du cahier des charges              |
| 2   | Peut-on utiliser **`JOIN`, `GROUP BY`, `AVG()`** (SQL vu dans un autre cours) ?                                                | Sinon, note moyenne calculée en PHP                          |
| 3   | Peut-on utiliser **`LIMIT`** ?                                                                                                 | Afficher seulement les derniers lieux sur l'accueil          |

## Utilisation de l'intelligence artificielle

Conformément aux règles du projet, l'aide externe est déclarée dans la
section 11 du [cahier des charges](cahier_charges.md#11-utilisation-doutils-dintelligence-artificielle)
(date, outil, éléments concernés, justification).
