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
- [Déploiement (Infomaniak)](#déploiement-infomaniak)
- [Structure du projet](#structure-du-projet)
- [Fonctionnement d'une page](#fonctionnement-dune-page)
- [Journal des étapes](#journal-des-étapes)
- [Questions ouvertes à poser au professeur](#questions-ouvertes-à-poser-au-professeur)
- [Utilisation de l'intelligence artificielle](#utilisation-de-lintelligence-artificielle)

## Documents du projet

| Document                                                     | Contenu                                                        |
| ------------------------------------------------------------ | -------------------------------------------------------------- |
| [`cahier_charges.md`](cahier_charges.md)                     | Cahier des charges : fonctionnalités, pages, rôles, données    |
| [`proposition_reduction_portee.md`](proposition_reduction_portee.md) | Réduction de la portée (projet réalisé seul), validée le 09.12.2026 |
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

3. **Créer la configuration des e-mails** : copier `config/mail.ini.example` en
   `config/mail.ini` (également ignoré par Git). Les valeurs par défaut
   envoient les e-mails à Mailpit : ils ne partent pas vraiment et s'affichent
   sur <http://localhost:8025>.

   ```bash
   cp config/mail.ini.example config/mail.ini
   ```

4. **Créer les tables** : ouvrir phpMyAdmin, sélectionner la base
   `my_database`, onglet _SQL_, coller le contenu de
   [`src/db/script.sql`](src/db/script.sql) et exécuter. Le script peut être
   relancé : il supprime puis recrée toutes les tables (les données sont
   perdues). Il crée aussi deux comptes de test (un administrateur et un
   utilisateur), dont les mots de passe sont indiqués en commentaire dans le
   script.

5. **Ouvrir l'application** : <http://localhost:8080/public/>

   Apache sert la racine du projet ; c'est pour cela que l'adresse contient
   `/public/`. Seul ce dossier contient des pages destinées au navigateur.

## Déploiement (Infomaniak)

**Application en ligne : <https://progserv2.laurenternst.ch>**

Procédure du cours
[_Déployer un site ou une application web sur Internet_](https://github.com/heig-vd-progserv-course/heig-vd-progserv1-course/tree/main/01-contenus-du-cours/06.02-deployer-un-site-ou-une-application-web-sur-internet)
(ProgServ1), rappelée au chapitre 4 de ProgServ2.

### Organisation sur le serveur

```text
/sites/progserv2.laurenternst.ch/
├── components/
├── config/
│   └── database.ini     Créé directement sur le serveur (jamais versionné)
├── public/              ◄ Répertoire racine du site (seul dossier visible)
└── src/
```

Le **répertoire racine** du site est `public/` (Manager Infomaniak → site →
**Général**). Les dossiers `config/`, `src/` et `components/` ne sont donc pas
accessibles depuis le navigateur, comme en local.

### Étapes du premier déploiement

1. **Site** : Manager Infomaniak → hébergement → **Ajouter un site** → projet
   vierge, Apache/PHP, sous-domaine `progserv2` du domaine existant, dernière
   version de PHP.
2. **Répertoire racine** : `/sites/progserv2.laurenternst.ch/public`.
3. **Base de données** : hébergement → **Base de données** → nouvelle base et
   nouvel utilisateur avec tous les droits. Infomaniak préfixe les noms.
4. **Schéma et données** : phpMyAdmin d'Infomaniak → base sélectionnée →
   **Importer** → `src/db/script.sql`.
5. **Fichiers** : envoi par SFTP (FileZilla) des dossiers `public/`, `src/`,
   `components/` et `config/` (sans `database.ini` local) dans
   `/sites/progserv2.laurenternst.ch/`. Identifiants : hébergement → **FTP / SSH**.
6. **Configuration** : sur le serveur, copie de `config/database.ini.example`
   en `config/database.ini`, avec les informations de la base Infomaniak (hôte
   `….myd.infomaniak.com`, port 3306, nom de la base, utilisateur, mot de
   passe **entre guillemets doubles**). Ces valeurs ne figurent pas dans le
   dépôt.
7. **Erreurs PHP masquées** : site → **PHP / Apache** → `display_errors`
   désactivé. Un message d'erreur affiché en ligne révèle les chemins du
   serveur.
8. **Tests** : voir le tableau ci-dessous.

### E-mails en production

Les e-mails partent d'une adresse du **service de messagerie Infomaniak** lié
au domaine : `no-reply@laurenternst.ch` (chapitre 10 du cours). Mise en place
(09.12.2026) :

1. **Adresse** : Manager Infomaniak → **Service Mail** → création de
   `no-reply@laurenternst.ch` avec un mot de passe dédié. Vérification de la
   connexion sur <https://mail.infomaniak.com>.
2. **Configuration** : en local, copie de `config/mail.ini.example` en
   `config/mail.ini.infomaniak` (ignoré par Git), avec les valeurs
   d'Infomaniak : `mail.infomaniak.com`, port 465, `authentication = true`,
   l'adresse comme `username` **et** comme `from_email` (Infomaniak exige que
   l'expéditeur soit l'adresse authentifiée), mot de passe **entre guillemets
   doubles**. Les valeurs doivent être sur des lignes actives : une ligne qui
   commence par `;` est un commentaire, ignoré par `parse_ini_file()`.
3. **Fichiers** : envoi par SFTP (FileZilla) de `src/` (avec `classes/Mails/`
   et `classes/PHPMailer/`) et `public/`.
4. **`config/mail.ini`** : envoi par SFTP du fichier de configuration dans
   `/sites/progserv2.laurenternst.ch/config/`, **sous le nom exact
   `mail.ini`**.
5. **Tests** : voir le tableau [Tests en ligne](#tests-en-ligne).

**Problème rencontré** : après le premier envoi, la modération affichait
« L'e-mail d'information n'a pas pu être envoyé ». Un script de diagnostic
temporaire (supprimé ensuite du serveur) a montré que `config/mail.ini`
n'existait pas sur le serveur : il n'y avait qu'un fichier `.mail.ini.swp`,
laissé par l'éditeur `vim` après une modification non enregistrée en SSH. Les
identifiants, eux, étaient corrects (connexion SMTP testée depuis Docker).
Solution : préparer `mail.ini` en local, l'envoyer avec FileZilla et supprimer
le fichier `.swp` (il pouvait contenir le mot de passe).

Sans `config/mail.ini` sur le serveur, les comptes sont créés et les décisions
de modération enregistrées, mais un message indique que l'e-mail n'a pas pu
être envoyé (voir l'[étape 9](#étape-9--envoi-des-e-mails-séance-10-09122026)).

### Comptes en production

Les mots de passe des comptes de test (`admin`, `testeur`) figurent dans
`script.sql`. Après l'import sur Infomaniak, ces comptes sont désactivés et un
compte personnel reçoit le rôle administrateur (phpMyAdmin → onglet SQL) :

```sql
UPDATE users SET role = 'admin' WHERE username = '<nom du compte>';
UPDATE users SET is_active = 0 WHERE username IN ('admin', 'testeur');
```

Les comptes sont désactivés plutôt que supprimés : supprimer `testeur`
supprimerait aussi ses avis de démonstration (`ON DELETE CASCADE`).

### Mettre à jour le site

Après la fusion d'une PR dans `main` : `git switch main && git pull`, puis
renvoyer par SFTP les dossiers modifiés (`public/`, `src/`, `components/`).
**Ne pas écraser `config/database.ini` ni `config/mail.ini`** sur le serveur. Si `script.sql` a
changé, le réimporter dans phpMyAdmin (il supprime et recrée les tables : les
données saisies en ligne sont perdues).

### Tests en ligne

| Test | Résultat |
| --- | --- |
| Accueil : lieux publiés lus dans la base Infomaniak | ✅ 3 lieux |
| Recherche avec filtres (`?canton=VS&price=free`) | ✅ 1 lieu (Lac de Tseuzier) |
| Fiche d'un lieu avec avis et note moyenne (`?id=1`) | ✅ 4,5 / 5, 2 avis |
| Lieu en attente (`?id=4`) | ✅ Non affiché (erreur 404) |
| Proposer un lieu (écriture dans la base) | ✅ Message de confirmation, lieu enregistré avec le statut `pending` |
| Changement de langue FR/EN | ✅ Interface en anglais puis retour en français |
| `config/database.ini` inaccessible depuis le navigateur | ✅ Fichier non servi (hors du répertoire racine) |
| Aucune erreur PHP affichée | ✅ |
| Visiteur sur `spot-create.php` et `admin-spots.php` (05.12.2026) | ✅ Redirection vers la page de connexion |
| En-tête d'un visiteur | ✅ Accueil, Lieux, Connexion, Inscription |
| Inscription, connexion, proposition et modération d'un lieu | ✅ |
| Comptes de test `admin` et `testeur` | ✅ Désactivés (`is_active = 0`) ; l'administrateur est un compte personnel |
| E-mail de bienvenue à l'inscription avec une vraie adresse (09.12.2026) | ✅ Reçu, expéditeur `no-reply@laurenternst.ch` |
| Refus d'un lieu avec motif | ✅ E-mail « Votre lieu n'a pas été publié » reçu, avec le motif |
| Publication d'un lieu | ✅ E-mail « Votre lieu a été publié » reçu |

## Structure du projet

```text
progserv2/
├── components/               Parties d'interface réutilisables (chapitre 5)
│   ├── head.php              <head> : encodage, titre, description, CSS
│   ├── header.php            En-tête et menu de navigation
│   ├── footer.php            Pied de page (avec l'avertissement légal)
│   └── spot-card.php         Carte résumant un lieu
├── config/
│   ├── database.ini.example  Modèle de configuration de la base (versionné)
│   ├── database.ini          Vraie configuration de la base (NON versionnée)
│   ├── mail.ini.example      Modèle de configuration des e-mails (versionné)
│   └── mail.ini              Vraie configuration des e-mails (NON versionnée)
├── docs/                     Maquette, diagrammes MCD/MLD/MPD, workflow Git
├── public/                   Seul dossier destiné au navigateur
│   ├── css/styles.css        Feuille de style
│   ├── index.php             Page d'accueil
│   ├── spots.php             Liste et recherche des lieux (filtres)
│   ├── spot.php              Détail d'un lieu (fiche, avis, note moyenne)
│   ├── spot-create.php       Proposer un lieu (personnes connectées)
│   ├── register.php          Inscription
│   ├── login.php             Connexion
│   ├── logout.php            Déconnexion
│   ├── admin-spots.php       Modération des lieux (administrateurs)
│   └── 403.php               Accès refusé
├── src/
│   ├── classes/              Classes PHP (une classe par fichier)
│   │   ├── Database.php
│   │   ├── DatabaseInterface.php
│   │   ├── Mails/            Envoi des e-mails (chapitre 10)
│   │   │   ├── Mailer.php
│   │   │   └── MailerInterface.php
│   │   ├── PHPMailer/        Bibliothèque PHPMailer 7.0.0 (copiée depuis le cours)
│   │   │   └── PHPMailer/    PHPMailer.php, SMTP.php, Exception.php…
│   │   ├── References/       Listes fixes : cantons, types, équipements
│   │   │   ├── ReferencesManager.php
│   │   │   └── ReferencesManagerInterface.php
│   │   ├── Reviews/          Avis
│   │   │   ├── Review.php
│   │   │   ├── ReviewsManager.php
│   │   │   └── ReviewsManagerInterface.php
│   │   ├── Spots/            Lieux
│   │   │   ├── Spot.php
│   │   │   ├── SpotsManager.php
│   │   │   └── SpotsManagerInterface.php
│   │   └── Users/            Utilisateurs
│   │       ├── User.php
│   │       ├── UsersManager.php
│   │       └── UsersManagerInterface.php
│   ├── db/script.sql         Création de la base + données de test
│   ├── i18n/                 Multilingue (chapitre 7)
│   │   ├── i18n.php          Langue du cookie, chargement des traductions, formulaire de langue
│   │   └── translations/     fr.php, en.php : un tableau de textes par langue
│   └── utils/
│       ├── autoloader.php    Chargement automatique des classes
│       ├── auth.php          isLoggedIn(), isAdmin(), requireLogin(), requireAdmin()
│       ├── constants.php     Codes autorisés (types, équipements, prix)
│       └── functions.php     render(), getQueryParameter() et getPostParameter()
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
| `header.php`    | Logo et menu : Accueil, Lieux, Proposer un lieu, Connexion, Inscription    |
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
- Test avec la base (fait à l'étape 5) : l'accueil affiche bien les 3 lieux
  publiés du script de test (Col du Mollendruz, Lac de Tseuzier, Col des
  Mosses). Le lieu en attente et le lieu refusé n'apparaissent pas.

#### 4.9 Limites connues à ce stade

- Les liens `login.php` et `register.php` du menu mènent à des pages qui
  n'existent pas encore (étape « Sessions et authentification »).
- Le dossier `componets/` (faute de frappe) a été supprimé et remplacé par
  `components/`.

### Étape 5 – Pages publiques « Recherche » et « Détail d'un lieu » (02.12.2026)

**Objectif :** réaliser les écrans 02 et 03 de la maquette, c'est-à-dire les
§ 4.2 et 4.3 du cahier des charges : rechercher un lieu avec des filtres, puis
consulter sa fiche avec ses avis et sa note moyenne. Branche Git :
`feature/pages-lieux`, créée à partir de `feature/poo`.

#### 5.1 Ce qui est enseigné et ce qui ne l'est pas

Avant d'écrire le code, le dépôt de ProgServ2 et celui de
[ProgServ1](https://github.com/heig-vd-progserv-course/heig-vd-progserv1-course)
(prérequis du cours) ont été parcourus :

| Élément                                                 | Où il est enseigné                              | Utilisé ? |
| ------------------------------------------------------- | ----------------------------------------------- | --------- |
| Formulaire `method="GET"`, `$_GET`, cases à cocher      | ProgServ1, chapitre 4 (formulaires)             | Oui       |
| Boutons radio, `fieldset`, `checked` / `selected`       | ProgServ2, chapitre 5 (`create.php`)            | Oui       |
| `in_array()`, `array_key_exists()`, `is_array()`        | ProgServ1 chap. 3 ; ProgServ2 chap. 7 et 9       | Oui       |
| `round()`, `count()`                                    | ProgServ1, chapitre 3 (exercices)               | Oui       |
| `filter_var(…, FILTER_VALIDATE_INT)`, `nl2br()`         | ProgServ2, chapitre 10                          | Oui       |
| `http_response_code()`                                  | ProgServ2, chapitre 8 (page 403)                | Oui (404) |
| Classe `\DateTime` et `->format()`                      | ProgServ2, chapitre 4 (`Tool`)                  | Oui       |
| `JOIN`, `AVG()`, `GROUP BY`, sous-requêtes `IN (SELECT…)` | Non trouvés                                   | **Non**   |
| Tableaux de formulaire `name="x[]"`                     | Non trouvé                                      | **Non**   |
| `trim()`, `continue`, balise `<dl>`                     | Non trouvés                                     | **Non**   |

Conséquences :

- **Les filtres sont appliqués en PHP, pas en SQL.** Les types d'hébergement
  et les équipements d'un lieu sont rangés dans des tables de liaison, donc les
  filtrer en SQL demanderait des jointures. À la place, on lit les lieux
  publiés, puis une boucle `foreach` garde ceux qui correspondent. C'est moins
  performant mais tout à fait suffisant pour le nombre de lieux du projet.
- **La note moyenne est calculée en PHP** : somme des notes ÷ nombre d'avis.
- **Chaque équipement a sa propre case à cocher**, avec un nom distinct
  (`amenity-water`, `amenity-fire`…), au lieu d'un tableau `amenities[]`.

#### 5.2 Libellés affichés : `src/utils/constants.php`

La base ne stocke que des **codes** (`tent`, `water`, `paved`…).
[`src/utils/constants.php`](src/utils/constants.php) associe chaque code à son
libellé français, comme `PET_SPECIES` dans l'exemple du chapitre 5 :

```php
const ACCOMMODATION_TYPES = ['tent' => 'Tente', '4x4' => 'Véhicule 4x4', 'campervan' => 'Camping-car'];
```

Ces constantes servent aussi de **liste des valeurs autorisées** pour les
filtres. À l'étape multilingue, elles seront remplacées par les fichiers de
traduction.

#### 5.3 Tables de référence : `References\ReferencesManager`

[`ReferencesManager`](src/classes/References/ReferencesManager.php) lit les
listes fixes de la base :

| Méthode                        | Renvoie                                  | Exemple                         |
| ------------------------------ | ---------------------------------------- | ------------------------------- |
| `getCantons()`                 | `[code => nom]`, trié par nom            | `['VD' => 'Vaud', …]`           |
| `getAccessTypeCodes()`         | `[id => code]`                           | `[1 => 'paved', 2 => 'track']`  |
| `getAccommodationTypeCodes()`  | `[id => code]`                           | `[1 => 'tent', …]`              |
| `getAmenityCodes()`            | `[id => code]`                           | `[1 => 'water', …]`             |

**Pourquoi :** la table `spots` contient `access_type_id = 1`, et la table de
liaison contient `accommodation_type_id = 2`. Ces tableaux convertissent
l'identifiant en code (`2` → `'4x4'`), puis `constants.php` convertit le code en
libellé (`'4x4'` → `'Véhicule 4x4'`).

Les trois dernières méthodes partagent une méthode privée,
`getCodesFromTable()`. Le nom de la table y est inséré dans la requête, ce qui
est sans danger : il est écrit en dur dans le code et ne vient jamais de
l'utilisateur.

#### 5.4 Lieux : types d'hébergement, équipements et recherche

- [`Spot`](src/classes/Spots/Spot.php) a deux nouvelles propriétés :
  `accommodationTypes` et `amenities`. Ce sont des tableaux de codes, par
  exemple `['tent', '4x4']`, avec leurs getters et setters.
- [`SpotsManager`](src/classes/Spots/SpotsManager.php) :
  - **le constructeur** lit une seule fois les correspondances id → code
    (avec `ReferencesManager`) ;
  - **`createSpot()`** remplit maintenant aussi les types et les équipements
    de chaque lieu, en lisant les tables `spot_accommodation_types` et
    `spot_amenities` avec deux requêtes préparées ;
  - **`searchPublishedSpots($accommodationType, $cantonCode, $amenities, $price)`**
    est la nouvelle méthode de recherche. Pour chaque lieu publié, une variable
    `$matches` vaut `true` au départ. Chaque filtre actif qui n'est pas
    respecté la passe à `false`. Le lieu est gardé seulement si `$matches` est
    encore `true`. Les équipements sont cumulatifs : cocher « Eau » et « Feu »
    affiche les lieux qui ont **les deux**.

#### 5.5 Avis et utilisateurs

- [`Reviews\Review`](src/classes/Reviews/Review.php) : un avis (note,
  commentaire, date de visite en `\DateTime`, auteur, lieu). Les constantes
  `MIN_RATING` et `MAX_RATING` valent 1 et 5.
- [`Reviews\ReviewsManager`](src/classes/Reviews/ReviewsManager.php) :
  - `getReviewsBySpotId($spotId)` renvoie les avis d'un lieu, les plus récents
    d'abord ;
  - `getAverageRating($reviews)` renvoie la moyenne arrondie à une décimale, ou
    `null` s'il n'y a aucun avis (pas de division par zéro).
- [`Users\User`](src/classes/Users/User.php) et
  [`Users\UsersManager`](src/classes/Users/UsersManager.php) : version
  minimale, qui sert seulement à afficher le nom de l'auteur d'un avis. La
  requête ne lit volontairement **pas** le mot de passe. L'inscription et la
  connexion compléteront ces classes.

#### 5.6 Page « Rechercher un lieu » : `public/spots.php`

1. **Lecture des filtres** : chaque filtre est lu avec la nouvelle fonction
   `getQueryParameter()` de [`functions.php`](src/utils/functions.php). Elle
   renvoie `''` si le paramètre est absent ou si c'est un tableau. Une URL
   modifiée à la main, comme `?canton[]=VD`, ne provoque donc pas d'erreur.
2. **Validation** : une valeur n'est acceptée que si elle figure dans la liste
   connue, vérifiée avec `array_key_exists()` sur les constantes ou sur la
   liste des cantons. Sinon, le filtre est ignoré. On ne fait jamais confiance
   aux données reçues.
3. **Recherche** avec `searchPublishedSpots()`.
4. **Affichage** :
   - le formulaire garde les choix faits, grâce à `selected` et `checked` ;
   - un lien « Réinitialiser » vide les filtres ;
   - la page indique le nombre de résultats (« 1 lieu trouvé » ou « 3 lieux
     trouvés ») et affiche les cartes, ou un message s'il n'y a aucun
     résultat.

**Pourquoi la méthode `GET` :** une recherche ne modifie rien. Les filtres
apparaissent dans l'URL, qu'on peut donc partager ou ajouter aux favoris du
navigateur.

#### 5.7 Page « Détail d'un lieu » : `public/spot.php`

1. L'identifiant est lu dans l'URL (`spot.php?id=1`) et vérifié avec
   `filter_var(…, FILTER_VALIDATE_INT)`.
2. Si le lieu n'existe pas ou **n'est pas publié** (en attente ou refusé), la
   page renvoie le code HTTP **404** et affiche « Lieu introuvable ». Un lieu
   non validé ne doit pas être visible du public. Son auteur et
   l'administrateur pourront le voir après l'étape d'authentification.
3. Sinon, la page affiche :
   - le nom, le canton, gratuit ou payant, et la note moyenne avec le nombre
     d'avis ;
   - **l'avertissement légal** exigé par le cahier des charges (§ 2.4) ;
   - la description ;
   - un tableau d'informations : coordonnées GPS, altitude, accès, types
     d'hébergement, équipements ;
   - la liste des avis : note, auteur, date de visite et commentaire.
4. `nl2br(htmlspecialchars(…))` conserve les retours à la ligne des textes
   saisis. L'échappement est fait **avant** : sinon, du HTML malveillant
   passerait.

#### 5.8 Autres modifications

- [`components/spot-card.php`](components/spot-card.php) affiche maintenant les
  types d'hébergement sous forme d'étiquettes. Un commentaire `@var` indique à
  l'éditeur le type de `$spot`, pour supprimer un faux avertissement
  d'Intelephense.
- [`public/index.php`](public/index.php) inclut `constants.php`, dont la carte
  a besoin.
- [`public/css/styles.css`](public/css/styles.css) contient les styles du
  formulaire de filtres, des étiquettes, de l'avertissement, du tableau
  d'informations et des avis.

#### 5.9 Tests effectués (avec Docker et les données de `script.sql`)

| URL testée                                        | Résultat attendu                       | Obtenu |
| ------------------------------------------------- | -------------------------------------- | ------ |
| `spots.php`                                       | Les 3 lieux publiés                    | ✅     |
| `spots.php?accommodation-type=campervan`          | Mollendruz, Mosses                     | ✅     |
| `spots.php?canton=VS`                             | Tseuzier                               | ✅     |
| `spots.php?price=paid`                            | Mosses                                 | ✅     |
| `spots.php?amenity-water=1&amenity-fire=1`        | Mollendruz                             | ✅     |
| `spots.php?amenity-electricity=1&price=free`      | Aucun lieu                             | ✅     |
| `spots.php?canton[]=VD&price=xyz&accommodation-type=<script>` | Filtres invalides ignorés, pas d'erreur | ✅ |
| `spot.php?id=1`                                   | Fiche, note 4.5 sur 2 avis             | ✅     |
| `spot.php?id=4` (en attente), `id=5` (refusé)     | 404 « Lieu introuvable »               | ✅     |
| `spot.php?id=999`, `id=abc`, `id[]=1`, sans `id`  | 404 « Lieu introuvable »               | ✅     |

Les journaux d'Apache ne contiennent aucune erreur ni aucun avertissement PHP.

#### 5.10 Limites connues

- Chaque manager ouvre sa propre connexion à la base (`new Database()`), comme
  dans le cours. Une page peut donc en ouvrir plusieurs, ce qui reste
  acceptable à cette échelle.
- Pour chaque lieu, deux petites requêtes lisent ses types et ses équipements,
  et une requête par avis lit son auteur. Avec des jointures, une seule requête
  suffirait (voir la [question 2](#questions-ouvertes-à-poser-au-professeur)).
- Les cartes de la liste n'affichent pas encore la note moyenne.

### Étape 6 – Sécurité et formulaire « Proposer un lieu » (séance 7, 02.12.2026)

**Objectif :** protéger toute l'application contre les attaques courantes
(critère 6 de la grille : « injection SQL, XSS, etc. »). Le chapitre 6 du cours
enseigne deux protections : les **requêtes préparées** (contre l'injection
SQL) et l'**échappement** avec `htmlspecialchars()` (contre le XSS). Les
contraintes du projet y ajoutent les acquis de ProgServ1 : **validation côté
client et côté serveur** et nettoyage des saisies. Branche Git :
`feature/securite`, créée à partir de `feature/pages-lieux`.

L'étape comporte deux parties :

1. un **audit** du code existant ;
2. le premier formulaire qui **écrit** dans la base, « Proposer un lieu »
   (écran 08 de la maquette, § 4.2 du cahier des charges). Jusqu'ici, les pages
   ne faisaient que lire des données : c'est avec ce formulaire que la
   validation des saisies devient nécessaire.

#### 6.1 Audit du code existant

| Point vérifié                                    | Résultat                                                                                   |
| ------------------------------------------------ | ------------------------------------------------------------------------------------------ |
| Requêtes SQL                                     | Les 8 requêtes sont préparées ; toutes les valeurs sont liées avec `bindValue()`.           |
| Nom de table dans `ReferencesManager`            | Inséré dans la requête, mais écrit en dur dans le code : jamais une saisie de l'utilisateur. |
| Affichage des données                            | Toutes les sorties passent par `htmlspecialchars()`, sauf deux `count()`, qui sont des nombres. |
| Paramètres d'URL (`$_GET`)                       | Lus avec `getQueryParameter()` et comparés à une liste de valeurs connues.                  |
| Erreur de connexion à la base                    | PHP 8.2+ masque le mot de passe dans la trace d'erreur (`SensitiveParameter`).              |
| Mot de passe de la base                          | Dans `config/database.ini`, ignoré par Git.                                                 |

**Conclusion :** aucune faille trouvée. Les pages existantes n'ont pas été
modifiées.

#### 6.2 Où sont vérifiées les données ?

Le formulaire reprend le modèle de l'exercice 1 du chapitre 4 (classe `Tool`
et page `create.php`). La vérification se fait en trois couches :

```text
Navigateur        Attributs HTML : required, minlength, maxlength, min, max
   │              → message immédiat, mais facile à contourner
   ▼
Page PHP          spot-create.php : nombres, listes (canton, accès, prix),
   │              au moins un type d'hébergement → liste de TOUTES les erreurs
   ▼
Objet Spot        Constructeur : longueur du nom et de la description,
   │              coordonnées en Suisse, altitude, statut → exception
   ▼
Base de données   Requêtes préparées + contraintes CHECK et clés étrangères
```

**Pourquoi valider aussi côté serveur :** la validation du navigateur aide
l'utilisateur, mais n'importe qui peut la contourner, par exemple en
modifiant le HTML ou en envoyant la requête avec `curl`. Seule la
validation côté serveur protège réellement les données.

#### 6.3 Validation dans la classe `Spot`

[`Spot`](src/classes/Spots/Spot.php) contient maintenant ses règles sous forme
de **constantes** :

| Constante                                 | Valeur          | Pourquoi                                    |
| ----------------------------------------- | --------------- | ------------------------------------------- |
| `NAME_MIN_LENGTH` / `NAME_MAX_LENGTH`     | 3 / 100         | 100 = taille de la colonne `VARCHAR(100)`   |
| `DESCRIPTION_MIN_LENGTH` / `…_MAX_LENGTH` | 10 / 2000       | Une description utile, mais pas un roman    |
| `LATITUDE_MIN` / `LATITUDE_MAX`           | 45.8 / 47.9     | Limites de la Suisse                        |
| `LONGITUDE_MIN` / `LONGITUDE_MAX`         | 5.9 / 10.5      | Limites de la Suisse                        |
| `ALTITUDE_MIN` / `ALTITUDE_MAX`           | 0 / 4634        | 4634 m = pointe Dufour, sommet de la Suisse |

Le constructeur vérifie ces règles, comme celui de la classe `Tool` du cours.
Si une valeur est invalide, il lève une `InvalidArgumentException` avec un
message clair. Un objet `Spot` ne peut donc **jamais** contenir de données
invalides, d'où qu'elles viennent. Il vérifie aussi que le statut existe, et
qu'un lieu refusé a un motif (même règle que la contrainte `CHECK` de la base).

Les **mêmes constantes** remplissent les attributs HTML du formulaire, par
exemple `maxlength="<?= Spot::NAME_MAX_LENGTH ?>"`. Les règles sont donc
écrites une seule fois : le client et le serveur restent toujours d'accord.

#### 6.4 Enregistrement : `SpotsManager::addSpot()`

[`addSpot(Spot $spot)`](src/classes/Spots/SpotsManager.php) suit le modèle
`addTool()` du cours :

1. `INSERT INTO spots (…) VALUES (:name, :description, …)`, avec une valeur
   liée par `bindValue()` pour chaque colonne ;
2. récupération de l'identifiant créé avec `lastInsertId()` ;
3. une ligne dans `spot_accommodation_types` pour chaque type d'hébergement,
   et une ligne dans `spot_amenities` pour chaque équipement, grâce à la
   méthode privée `addLink()`.

Détails :

- `is_free` est envoyé sous la forme `1` ou `0`, car `BOOLEAN` est un nombre
  dans MariaDB.
- `getIdFromCode()` fait la conversion inverse de l'étape 5, de code vers
  identifiant (`'4x4'` → `2`), avec une simple boucle `foreach`.
- Comme dans `ReferencesManager`, les noms de table et de colonne de
  `addLink()` sont écrits en dur dans `addSpot()`. Seules les valeurs viennent
  de l'utilisateur, et elles sont liées.

#### 6.5 Page « Proposer un lieu » : `public/spot-create.php`

Déroulement, quand le formulaire est envoyé (`POST`) :

1. **Lecture** des champs avec la nouvelle fonction `getPostParameter()` de
   [`functions.php`](src/utils/functions.php). Elle suit le même principe que
   `getQueryParameter()` : un formulaire modifié qui envoie un tableau
   (`name[]=…`) ne provoque pas d'erreur PHP.
2. **Cases à cocher** : la page parcourt seulement les codes connus
   (`ACCOMMODATION_TYPES`, `AMENITIES`). Un code inventé, comme
   `accommodation-yacht`, est donc simplement ignoré.
3. **Validation dans la page** : latitude et longitude numériques
   (`is_numeric()`), altitude entière si elle est remplie
   (`filter_var(…, FILTER_VALIDATE_INT)`), prix, canton et accès présents dans
   leur liste (`array_key_exists()`), au moins un type d'hébergement. Toutes les
   erreurs sont affichées en même temps.
4. **Création de l'objet `Spot`** dans un bloc `try … catch`. Le constructeur
   vérifie le reste (§ 6.3). Le nouveau lieu reçoit toujours le statut
   `pending` : il n'est pas visible avant d'avoir été validé par un
   administrateur.
5. **Enregistrement** avec `addSpot()`, puis **redirection** vers
   `spot-create.php?success=1`, qui affiche un message de remerciement. Grâce
   à cette redirection, recharger la page ne renvoie pas le formulaire une
   seconde fois (pas de doublon).

Choix de sécurité supplémentaires :

- En cas d'erreur de la base (`PDOException`), la page affiche un message
  général, et non le message technique de MariaDB. Contrairement à l'exemple du
  cours, cela évite de révéler la structure de la base.
- Après une erreur, le formulaire est réaffiché avec les valeurs saisies,
  toutes passées par `htmlspecialchars()`, y compris dans le `<textarea>`. Une
  valeur comme `"><script>…` reste donc du texte.
- Les messages d'erreur sont aussi échappés, même s'ils sont écrits par
  l'application : c'est une habitude sûre.

Le menu ([`header.php`](components/header.php)) contient un nouveau lien
« Proposer un lieu ».

#### 6.6 Tests effectués

Les envois ont été faits avec `curl`, ce qui **contourne** la validation du
navigateur : seul le serveur protège.

| Envoi                                                                | Résultat attendu                                  | Obtenu |
| -------------------------------------------------------------------- | ------------------------------------------------- | ------ |
| Formulaire valide                                                    | Lieu `pending` en base, liens créés, redirection   | ✅     |
| Formulaire vide                                                      | 6 erreurs affichées en même temps                  | ✅     |
| `latitude=46,7`, `longitude=abc`, `altitude=12.5`, `canton=XX`…      | Une erreur par champ                               | ✅     |
| Nom de 2 caractères                                                  | « au moins 3 caractères »                          | ✅     |
| Latitude de Paris (48.8566)                                          | « comprise entre 45.8 et 47.9 (Suisse) »           | ✅     |
| Altitude 9000                                                        | « comprise entre 0 et 4634 mètres »                | ✅     |
| Tableaux `name[]=x`, `canton[]=VD`                                   | Erreurs de validation, aucune erreur PHP           | ✅     |
| Code inventé `accommodation-yacht=1`                                 | Ignoré → « au moins un type d'hébergement »        | ✅     |
| Nom `<script>alert("XSS")</script>`, description `'); DROP TABLE spots; --` | Enregistrés comme du texte ; la table existe toujours | ✅ |
| Ce lieu publié, puis affiché (fiche, liste, accueil, `<title>`)      | Texte affiché, aucun script exécuté                | ✅     |
| Réaffichage avec `"><script>` et `</textarea><script>`               | Valeurs échappées dans le formulaire               | ✅     |
| Pages existantes avec la nouvelle validation de `Spot`               | Les 5 lieux du script sont toujours valides        | ✅     |

Les journaux d'Apache ne contiennent aucun avertissement PHP. Les deux lieux
de test ont ensuite été supprimés de la base.

#### 6.7 Limites connues

- **Pas encore d'authentification :** la page est accessible à tous, et le
  lieu est enregistré sans auteur (`user_id` vide). À l'étape « Sessions et
  authentification », elle sera réservée aux personnes connectées, qui en
  deviendront l'auteur.
- **CSRF :** pas de protection pour l'instant, car elle n'est pas enseignée
  (voir la [question 1](#questions-ouvertes-à-poser-au-professeur)).
- **Coordonnées en champ texte :** un champ `type="number"` n'accepte les
  décimales qu'avec l'attribut `step="any"`, qui n'est pas enseigné. La
  latitude et la longitude sont donc vérifiées seulement côté serveur (voir la
  [question 5](#questions-ouvertes-à-poser-au-professeur)).
- **Une erreur de l'objet à la fois :** les erreurs de la page sont toutes
  affichées ensemble, mais le constructeur de `Spot` s'arrête à la première
  (comme `Tool`). En pratique, les attributs HTML attrapent déjà ces erreurs
  dans le navigateur.
- **Longueurs en octets :** `strlen()` compte une lettre accentuée comme 2.
  Un nom de 100 caractères avec des accents peut donc passer dans le
  navigateur, mais être refusé par le serveur. C'est sans danger : la règle
  serveur est plus stricte.
- **Pas de transaction :** si l'ajout d'un type échouait après l'ajout du
  lieu, celui-ci resterait sans type. Les transactions ne sont pas enseignées,
  et le risque est très faible : les codes sont vérifiés avant l'ajout.

### Étape 7 – Multilingue français / anglais (séance 8, 04.12.2026)

**Objectif :** traduire toute l'interface en français et en anglais (critère 7
de la grille : « gestion multilingue sur toutes les pages » ; § 4.6 du cahier
des charges). Chapitre 7 du cours : cookies et fichiers de traduction. Branche
Git : `feature/i18n`.

#### 7.1 Principe

```text
Navigateur ──► public/spots.php
                 │
                 ├─ handleLanguageForm()   → si le formulaire de langue est envoyé :
                 │                            setcookie('language', 'en') puis redirection
                 │                            vers la même page (paramètres conservés)
                 ├─ getLanguage()          → lit le cookie, n'accepte que 'fr' ou 'en'
                 ├─ loadTranslation('en')  → require src/i18n/translations/en.php
                 │                            → tableau $translations
                 └─ HTML : <html lang="en">, textes $translations['search'][...],
                           render('header', ['translations' => …, 'language' => …])
```

- **Fichiers de traduction** : un fichier par langue qui renvoie un tableau
  (`return [...]`), comme l'exemple 07 du cours. Les textes sont rangés par
  page (`home`, `search`, `spot`, `spot_form`) et par composant (`header`,
  `footer`).
- **Cookie `language`**, valable 30 jours, chemin `/` (tout le site).
- **Sélecteur de langue** dans l'en-tête, donc sur toutes les pages. Le
  formulaire n'a pas d'attribut `action` : il est envoyé à la page courante,
  avec ses paramètres (filtres de recherche, `?id=3`).
- **Codes de la base** (types d'hébergement, équipements, accès, prix) : seul le
  code est stocké. `constants.php` ne contient plus que la liste des codes
  autorisés ; le libellé vient du fichier de traduction, sous la même clé.
- **Composants** : `render()` ne voit pas les variables de la page. Chaque appel
  transmet donc `$translations` (et `$language` pour l'en-tête).

#### 7.2 Sécurité

- **Valeur du cookie vérifiée** avec une liste de langues autorisées
  (`SUPPORTED_LANGUAGES`), comme dans le contenu principal du chapitre. L'exemple
  07 du cours construit le chemin du fichier directement avec la valeur du
  cookie : un cookie modifié (`../../config/database`) pourrait alors charger un
  autre fichier PHP. Ici, `getLanguage()` et `loadTranslation()` refusent toute
  autre valeur.
- **Redirection après le changement de langue** : la page de destination est
  calculée avec `basename($_SERVER['SCRIPT_NAME'])`. Elle reste donc toujours
  une page de ce site (pas de redirection vers un site externe).
- Tous les textes traduits sont affichés avec `htmlspecialchars()`.

#### 7.3 Messages d'erreur du formulaire « Proposer un lieu »

Les messages des exceptions de `Spot` sont en français. Pour afficher des
erreurs traduites, la page vérifie désormais **tous** les champs elle-même,
avec les constantes de `Spot` (une seule source pour les limites). Le
constructeur de `Spot` reste une sécurité supplémentaire ; s'il refuse une
valeur, un message général traduit est affiché.

Effet secondaire positif : toutes les erreurs sont affichées en même temps
(limite « une erreur de l'objet à la fois » de l'étape 6 corrigée).

Les nombres sont ajoutés par concaténation (ex. : `'… entre' . ' 3 ' . 'et' .
' 100 ' . 'caractères.'`), sans `sprintf()`, qui n'est pas vu dans le cours.

#### 7.4 Tests

| Test | Résultat attendu | Résultat |
| --- | --- | --- |
| Première visite, sans cookie | Interface en français, `<html lang="fr">` | ✅ |
| Choix « English » depuis `spots.php?canton=VD&price=free` | Cookie `language=en` (30 jours), retour sur la même URL | ✅ |
| Les 4 pages + lieu introuvable en anglais | Titres, menus, libellés, pied de page en anglais | ✅ |
| Fiche d'un lieu en anglais | Types, équipements, accès traduits | ✅ |
| Formulaire invalide en anglais | 9 messages d'erreur en anglais, avec les limites | ✅ |
| Création d'un lieu en anglais | Redirection et message de confirmation en anglais | ✅ |
| Cookie modifié `language=../../config/database` | Ignoré : interface en français | ✅ |
| Langue inconnue envoyée (`language=de`) | Cookie non modifié, redirection | ✅ |
| Retour au français | Interface en français | ✅ |

Aucun avertissement PHP. Le lieu de test a ensuite été supprimé de la base.

#### 7.5 Limites connues

- **Noms des cantons** : ils viennent de la table `cantons` et restent en
  français (ex. : « Genève »). Les traduire demanderait une colonne par langue
  ou une liste des 26 noms dans chaque fichier de traduction.
- **Contenu des utilisateurs** (nom, description, avis) : non traduit, comme
  prévu par le cahier des charges.
- **Langue du profil** : passée en fonctionnalité optionnelle avec la
  réduction de portée validée le 09.12.2026 ; la langue reste choisie par
  cookie.

### Étape 8 – Sessions, authentification et autorisation (séance 9, 05.12.2026)

**Objectif :** créer un compte, se connecter et se déconnecter, garder la
session sur toutes les pages et réserver certaines pages selon le rôle
(critère 8 de la grille ; § 4.1 et § 4.4 du cahier des charges). Chapitre 8 du
cours, exemple `01-gestion-des-sessions`. Branche Git : `feature/auth`.

#### 8.1 Pages et accès

| Page | Visiteur | Utilisateur | Administrateur |
| --- | --- | --- | --- |
| Accueil, recherche, fiche d'un lieu | ✅ | ✅ | ✅ |
| `register.php`, `login.php` | ✅ | → accueil | → accueil |
| `spot-create.php` (proposer un lieu) | → connexion | ✅ | ✅ |
| `admin-spots.php` (modération) | → connexion | → 403 | ✅ |
| `403.php` | → connexion | ✅ | ✅ |
| `logout.php` | → accueil | déconnexion → accueil | déconnexion → accueil |

L'en-tête s'adapte : « Connexion / Inscription » pour un visiteur ; « Proposer
un lieu », le nom d'utilisateur et « Déconnexion » pour une personne connectée ;
« Modération » en plus pour un administrateur.

#### 8.2 Fonctionnement

- **Session sur toutes les pages** : chaque page appelle `session_start()`
  avant tout affichage. Après la connexion, la session contient `user_id`,
  `username` et `role`, comme dans l'exemple du cours.
- **Contrôles d'accès** regroupés dans `src/utils/auth.php` :
  `requireLogin()` reprend `private.php` du cours (redirection vers la
  connexion), `requireAdmin()` reprend `admin.php` (connexion, puis page 403 si
  le rôle n'est pas `admin`). Les pages n'ont plus qu'une ligne à écrire.
- **Mots de passe** : `password_hash()` à l'inscription et `password_verify()`
  à la connexion, dans `UsersManager` (`addUser()`, `authenticate()`). L'objet
  `User` ne contient jamais le mot de passe.
- **Validation** : dans la page (messages traduits, toutes les erreurs
  ensemble) et dans le constructeur de `User` (comme `Spot`). Nom d'utilisateur
  de 3 à 50 caractères, e-mail valide (`FILTER_VALIDATE_EMAIL`, ProgServ1), mot
  de passe d'au moins 8 caractères, confirmation identique, nom et e-mail
  uniques.
- **Connexion** : même message si le nom ou le mot de passe est faux, pour ne
  pas révéler quels noms d'utilisateur existent. Un compte désactivé
  (`is_active`) ne peut pas se connecter.
- **Déconnexion** : `session_destroy()` puis redirection vers l'accueil. La page
  suivante est une nouvelle requête sans session, donc l'en-tête est à jour.
- **Auteur d'un lieu** : `spot-create.php` enregistre `$_SESSION['user_id']`
  comme auteur.
- **Modération** (`admin-spots.php`) : liste des lieux en attente (auteur,
  canton, coordonnées, types, description), bouton « Publier » et formulaire
  « Refuser » avec motif obligatoire (500 caractères au maximum, contrainte
  `CHECK` de la base). Les requêtes `UPDATE` ne modifient qu'un lieu encore en
  attente (`AND status = 'pending'`).
- **Multilingue** : toutes les nouvelles pages et tous les messages existent en
  français et en anglais.

#### 8.3 Tests

| Test | Résultat attendu | Résultat |
| --- | --- | --- |
| Visiteur : en-tête | Connexion, Inscription | ✅ |
| Visiteur sur `spot-create.php`, `admin-spots.php`, `403.php` | Redirection vers la connexion | ✅ |
| Inscription invalide | 4 erreurs (nom, e-mail, longueur, confirmation) | ✅ |
| Inscription avec nom et e-mail déjà utilisés | 2 erreurs | ✅ |
| Inscription valide | Compte `user` créé, mot de passe haché (`$2y$…`), message sur la page de connexion | ✅ |
| Mauvais mot de passe | Message d'erreur général | ✅ |
| Connexion | Redirection vers l'accueil, nom dans l'en-tête | ✅ |
| Session sur l'accueil, la recherche, une fiche, le formulaire, la page 403 | Nom affiché sur chaque page | ✅ |
| Connexion ou inscription déjà connecté | Redirection vers l'accueil | ✅ |
| Utilisateur sur `admin-spots.php` | Page 403, code HTTP 403 | ✅ |
| Proposer un lieu connecté | Lieu `pending` avec l'auteur connecté | ✅ |
| Changement de langue connecté | Interface en anglais, toujours connecté | ✅ |
| Déconnexion | Retour à l'accueil, plus de session, formulaire de nouveau protégé | ✅ |
| Administrateur : en-tête et modération | Lien « Modération », 2 lieux en attente avec leur auteur | ✅ |
| Refus sans motif | Erreur | ✅ |
| Refus avec motif, puis publication | Statuts `refused` (avec motif) et `published` ; fiche publiée visible | ✅ |
| Action ou identifiant falsifiés | « Action invalide » | ✅ |
| Nom d'utilisateur `<script>x</script>` | Affiché comme du texte | ✅ |

Aucun avertissement PHP.

#### 8.4 Limites connues

- **`session_regenerate_id()`** (nouvel identifiant de session après la
  connexion, contre la fixation de session) n'est pas dans le cours : non
  utilisé (voir la [question 7](#questions-ouvertes-à-poser-au-professeur)).
- ~~**Message après une action falsifiée** : publier un lieu qui n'est plus en
  attente ne modifie rien dans la base, mais affiche quand même « Le lieu a été
  publié ».~~ **Corrigé à l'étape 9** : la page lit d'abord le lieu et refuse
  l'action s'il n'est plus en attente (sans `rowCount()`).
- **Profil** (§ 4.1) : la modification du profil sera ajoutée à une étape
  suivante.
- **Comptes de test en production** : les mots de passe des comptes `admin` et
  `testeur` figurent en commentaire dans `script.sql`. Sur Infomaniak, ces
  comptes sont désactivés (voir [Comptes en production](#comptes-en-production)).

### Étape 9 – Envoi des e-mails (séance 10, 09.12.2026)

**Objectif :** envoyer un e-mail de bienvenue à la création d'un compte et
informer l'auteur d'un lieu de sa publication ou de son refus, avec le motif
(critère 9 de la grille ; § 4.5 du cahier des charges). Chapitre 10 du cours :
bibliothèque PHPMailer, serveur SMTP Mailpit en local. Branche Git :
`feature/emails`.

#### 9.1 Installation de PHPMailer

Comme dans le cours (sans Composer, non enseigné), PHPMailer **7.0.0** est
copié manuellement : le contenu de son dossier `src` est placé dans
`src/classes/PHPMailer/PHPMailer/`. Les fichiers viennent de la solution de
l'exercice du chapitre 10.

Le dossier est dans `src/classes/` et non dans `src/` comme dans le cours :
l'autoloader du projet cherche les classes dans `src/classes/`. La classe
`PHPMailer\PHPMailer\PHPMailer` est donc trouvée dans
`src/classes/PHPMailer/PHPMailer/PHPMailer.php` sans modifier l'autoloader.

PHPMailer est **versionné** (comme dans la solution du cours) : il fait partie
du code à envoyer sur le serveur.

#### 9.2 Configuration : `config/mail.ini`

Même principe que `database.ini` : les informations du serveur SMTP sont dans
`config/mail.ini`, **non versionné** (ajouté au `.gitignore`, avec
`mail.ini.infomaniak` pour une copie locale de la configuration de
production). Le modèle `config/mail.ini.example` contient les valeurs de
Mailpit (hôte `mailpit`, port 1025, sans authentification) et, en commentaire,
celles d'Infomaniak (port 465, authentification).

#### 9.3 Classe `Mails\Mailer`

Le code d'envoi du cours (exemple `01-envoi-de-mail`) est placé dans une
classe, comme `Database`, pour ne pas le recopier dans deux pages :

- le **constructeur** lit `mail.ini` avec `parse_ini_file()` et convertit le
  port et l'authentification avec `filter_var()` (`FILTER_VALIDATE_INT`,
  `FILTER_VALIDATE_BOOLEAN`), comme le cours ;
- **`send($toEmail, $toName, $subject, $body)`** configure PHPMailer (SMTP,
  `SMTPS` si authentification, UTF-8, base64) et envoie l'e-mail.

Le corps est du **texte brut**. La version HTML est échappée avec
`htmlspecialchars()` puis `nl2br()`, comme dans la solution de l'exercice :
un nom d'utilisateur ou un motif de refus contenant du HTML s'affiche comme du
texte. La version texte (`AltBody`) n'est pas échappée : un client de
messagerie l'affiche telle quelle (le cours l'échappe aussi, ce qui ferait
apparaître `&amp;` à la place de `&`).

En cas d'échec, PHPMailer lance une exception (`new PHPMailer(true)`) : c'est
la page qui décide du message à afficher.

#### 9.4 E-mail de bienvenue : `public/register.php`

Après la création du compte, un e-mail est envoyé **dans la langue de
l'interface** (celle qui est enregistrée dans le compte). Le compte existe
déjà : si l'envoi échoue, la personne est quand même redirigée vers la
connexion, avec un message supplémentaire (`login.php?registered=mail_failed`).
Le message technique de PHPMailer n'est jamais affiché.

#### 9.5 E-mail de décision : `public/admin-spots.php`

Après « Publier » ou « Refuser », l'auteur du lieu reçoit un e-mail **dans la
langue de son compte** (colonne `users.language`), et non dans celle de
l'administrateur : les traductions sont chargées avec
`loadTranslation($author->getLanguage())`. L'e-mail contient le nom du lieu et,
pour un refus, le motif. Un lieu sans auteur n'envoie rien.

La décision est enregistrée même si l'e-mail ne part pas ; l'administrateur
voit alors un message d'erreur en plus de la confirmation
(`?done=published&mail=failed`).

**Correction au passage** (limite du § 8.4) : la page lit d'abord le lieu avec
`getSpotById()`. S'il n'existe pas ou n'est plus en attente, l'action est
refusée (« Action invalide »). Avant, une action falsifiée affichait « Le lieu
a été publié » sans rien modifier ; maintenant, aucun e-mail n'est envoyé pour
un lieu déjà traité.

#### 9.6 Traductions

Nouvelle section `mails` dans `fr.php` et `en.php` (salutation, textes,
signature, « Lieu : », « Motif : »), et un message `mail_failed` dans les
sections `login` et `admin`.

#### 9.7 Tests (Docker, Mailpit sur <http://localhost:8025>)

| Test | Résultat attendu | Résultat |
| --- | --- | --- |
| Inscription avec l'interface en français | E-mail « Bienvenue sur site4night » | ✅ |
| Inscription avec l'interface en anglais | E-mail « Welcome to site4night » | ✅ |
| Publication d'un lieu de `testeur` (compte en anglais), interface admin en français | E-mail « Your place has been published » | ✅ |
| Refus avec le motif `Propriété privée <b>interdit</b> & accès fermé` | E-mail en français avec le motif ; HTML échappé (`&lt;b&gt;`), texte brut intact | ✅ |
| Expéditeur | `site4night <no-reply@mailpit.localhost>` | ✅ |
| Nouvelle publication du même lieu (action falsifiée) | « Action invalide », aucun e-mail | ✅ |
| Identifiant inexistant (`spot-id=999`) | « Action invalide » | ✅ |
| Mailpit arrêté : inscription | Compte créé, message de confirmation + « L'e-mail de bienvenue n'a pas pu être envoyé » | ✅ |
| Mailpit arrêté : publication | Lieu publié, message de confirmation + message d'erreur pour l'e-mail | ✅ |

Les comptes et lieux de test ont ensuite été supprimés de la base locale.

#### 9.8 Limites connues

- ~~**Production** : le service de messagerie Infomaniak n'est pas encore
  configuré.~~ **Fait le 09.12.2026** : les e-mails partent en ligne depuis
  `no-reply@laurenternst.ch` (voir [E-mails en production](#e-mails-en-production)).
- **Temps d'attente** : si le serveur SMTP ne répond pas, la page attend la fin
  du délai de PHPMailer avant d'afficher le message d'erreur.
- **Pas de lien** vers le site dans les e-mails : l'adresse du site
  (localhost ou Infomaniak) devrait être ajoutée à la configuration.

### Réduction de la portée validée (09.12.2026)

Après le départ de Samuel Develey, une [réduction de la portée](proposition_reduction_portee.md)
a été proposée le 04.12.2026. L'enseignant l'a **validée le 09.12.2026**. Le
[cahier des charges](cahier_charges.md) a été mis à jour (branche
`docs/reduction-portee`) :

| Domaine | Avant | Après |
| --- | --- | --- |
| Profil | Tableau de bord + page de modification, langue dans le profil | Une page « Mon profil » (nom, e-mail, mot de passe) ; langue par cookie |
| Mes lieux | Modification et suppression | Liste avec statut ; suppression d'un lieu en attente ou refusé |
| Avis | Ajout, modification, suppression | Ajout et suppression |
| Administration | Modération des lieux et des avis | Modération des lieux |
| E-mails | Bienvenue et décision de modération | Bienvenue (la décision, devenue optionnelle, est déjà réalisée) |
| Workflow Git | Revues des pull requests | Relecture par l'auteur avant la fusion |
| Pages privées | 7 | 5 (minimum demandé) |

Tous les critères obligatoires de la grille restent couverts. Ce qui a été
retiré est listé, par ordre de priorité, dans les fonctionnalités optionnelles
(cahier des charges, section 9). Le modèle de données ne change pas.

**Reste à réaliser** : « Mon profil », « Mes lieux », « Rédiger un avis » (et
la suppression de son avis).

## Questions ouvertes à poser au professeur

| #   | Question                                                                                                                      | Impact                                                       |
| --- | ----------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------ |
| 1   | La protection **CSRF** est promise dans le cahier des charges (§ 7) mais n'est pas enseignée : peut-on l'ajouter ?            | Sinon, retirer la mention du cahier des charges              |
| 2   | Peut-on utiliser **`JOIN`, `GROUP BY`, `AVG()`** (SQL vu dans un autre cours) ?                                                | Actuellement filtres et moyenne en PHP ; le SQL serait plus efficace |
| 3   | Peut-on utiliser **`LIMIT`** ?                                                                                                 | Afficher seulement les derniers lieux sur l'accueil          |
| 4   | ~~Les notions de **ProgServ1** comptent-elles comme enseignées ?~~ **Réponse trouvée** : oui, les contraintes du projet libre demandent explicitement de respecter les acquis de ProgServ1 (validation côté serveur et client, nettoyage des saisies…). | Aucun |
| 5   | Peut-on utiliser l'attribut HTML **`step="any"`** (non trouvé dans les cours) ?                                                | Les coordonnées GPS pourraient être des champs `type="number"` validés par le navigateur (voir § 6.7) |
| 6   | Peut-on utiliser **`basename($_SERVER['SCRIPT_NAME'])`** et **`$_SERVER['QUERY_STRING']`** pour revenir sur la page courante après le choix de la langue ? | Sinon, rediriger toujours vers `index.php` (comme l'exemple du cours) : la personne perd la page et ses filtres |
| 7   | Peut-on utiliser **`session_regenerate_id()`** après la connexion (protection contre la fixation de session) ? | Sinon, la session garde le même identifiant avant et après la connexion (§ 8.4) |

## Utilisation de l'intelligence artificielle

Conformément aux règles du projet et au document
[_Justification de l'utilisation d'outils d'IA_](https://github.com/heig-vd-progserv-course/heig-vd-progserv2-course/blob/main/02-evaluations/02-projet-libre/JUSTIFICATION_IA.md)
du cours, chaque utilisation est décrite ci-dessous : **quoi**, **comment ça
fonctionne**, **pourquoi** et **comment c'est intégré**. Un résumé figure aussi
dans la section 11 du
[cahier des charges](cahier_charges.md#11-utilisation-doutils-dintelligence-artificielle).

### Étapes 1 à 3 – Documentation (19 et 20.11.2026)

J'ai utilisé Claude (Anthropic) pour relire le cahier des charges par rapport à
la grille d'évaluation, adapter la maquette Figma à la portée réduite,
compléter les diagrammes de données (`updated_at`, éléments optionnels) et
écrire le script SQL à partir de mon MPD. Le détail est donné dans le
[cahier des charges](cahier_charges.md#11-utilisation-doutils-dintelligence-artificielle)
et dans [`docs/maquette.md`](docs/maquette.md).

### Étape 4 – Structure du code orienté objet (02.12.2026)

J'ai utilisé Claude Code (Anthropic) pour générer une première version de la
structure du code : `autoloader.php`, `functions.php` (`render()`), les classes
`Database`, `Spots\Spot` et `Spots\SpotsManager` avec leurs interfaces, les
composants d'interface et la page d'accueil.

Cette structure sert de base à toutes les pages. Une page inclut l'autoloader,
crée un manager qui se connecte à la base grâce au fichier de configuration non
versionné, récupère des objets, puis les affiche avec des composants. Le
fonctionnement de chaque fichier est expliqué à l'[étape 4](#étape-4--structure-du-code-et-programmation-orientée-objet-séance-6-02122026).

Je l'ai utilisé pour gagner du temps sur la mise en place, qui reprend des
éléments déjà vus en cours. La première version générée utilisait des notions
non enseignées : je l'ai fait réécrire en suivant à la lettre la solution de
l'exercice 1 du chapitre 4 et les exemples du chapitre 5 (voir § 4.7). J'ai
relu le code pour pouvoir l'expliquer et le faire évoluer.

### Étape 5 – Pages de recherche et de détail (02.12.2026)

J'ai utilisé Claude Code (Anthropic) pour générer une première version des pages
`spots.php` et `spot.php` et des classes `ReferencesManager`, `Review`,
`ReviewsManager`, `User` et `UsersManager`, ainsi que des modifications de
`Spot` et `SpotsManager`.

Ces éléments réalisent la recherche filtrée et la fiche d'un lieu. Les filtres
sont validés puis appliqués en PHP par `searchPublishedSpots()`, et la note
moyenne est calculée par `getAverageRating()` (voir l'[étape 5](#étape-5--pages-publiques--recherche--et--détail-dun-lieu--02122026)).

Avant la génération, l'outil a vérifié dans les dépôts de ProgServ1 et de
ProgServ2 quelles fonctions et notions étaient enseignées (tableau du § 5.1).
Il a remplacé celles qui ne l'étaient pas (`JOIN`, `AVG()`, `trim()`,
`continue`, `<dl>`), puis testé chaque page avec la base de données (tableau du
§ 5.9). J'ai relu le code pour pouvoir l'expliquer et le faire évoluer.

### Étape 6 – Sécurité et formulaire « Proposer un lieu » (02.12.2026)

J'ai utilisé Claude Code (Anthropic) pour auditer le code existant (requêtes et
affichages), puis pour générer une première version de la page
`spot-create.php`, de la validation dans le constructeur de `Spot`, de la
méthode `SpotsManager::addSpot()` et de la fonction `getPostParameter()`.

Ces éléments protègent l'application et ajoutent le premier formulaire qui
écrit dans la base. Les données sont vérifiées dans le navigateur, dans la
page, puis dans l'objet `Spot`, et elles sont enregistrées avec des requêtes
préparées (voir l'[étape 6](#étape-6--sécurité-et-formulaire--proposer-un-lieu--séance-7-02122026)).

Avant la génération, l'outil a vérifié dans les cours ce qui était enseigné.
Le code suit la classe `Tool` et la page `create.php` du chapitre 4. Il
n'utilise pas `trim()`, `mb_strlen()`, `step="any"` ni les transactions, qu'on
ne trouve pas dans les cours. Il a ensuite testé le formulaire avec des données
invalides et malveillantes (tableau du § 6.6). J'ai relu le code pour pouvoir
l'expliquer et le faire évoluer.

### Étape 7 – Multilingue français / anglais (04.12.2026)

J'ai utilisé Claude Code (Anthropic) pour générer une première version de
`src/i18n/i18n.php`, des fichiers de traduction `fr.php` et `en.php`, et pour
remplacer les textes en dur des pages et des composants par les traductions.

Ces éléments répondent au critère « gestion multilingue sur toutes les pages »
(voir l'[étape 7](#étape-7--multilingue-français--anglais-séance-8-04122026)).
Ils suivent l'exemple 07 du chapitre 7 (un fichier de traduction par langue,
cookie, formulaire POST puis redirection) et la vérification de la langue du
contenu principal du chapitre.

Avant la génération, l'outil a lu le chapitre 7 et repéré une faiblesse de
l'exemple (chemin du fichier construit avec le cookie), corrigée ici par une
liste de langues autorisées. Les notions non trouvées dans le cours sont
signalées (question 6). Il a ensuite testé les pages dans les deux langues,
avec un cookie falsifié et une langue inconnue (tableau du § 7.4). J'ai relu le
code pour pouvoir l'expliquer et le faire évoluer.

### Étape 8 – Sessions, authentification et autorisation (05.12.2026)

J'ai utilisé Claude Code (Anthropic) pour générer une première version des
pages `register.php`, `login.php`, `logout.php`, `403.php` et
`admin-spots.php`, des fonctions de `src/utils/auth.php`, des méthodes
d'inscription, de connexion et de modération (`UsersManager`, `SpotsManager`)
et des traductions correspondantes.

Ces éléments répondent au critère « sessions, authentification et autorisation
sur toutes les pages » (voir l'[étape 8](#étape-8--sessions-authentification-et-autorisation-séance-9-05122026)).
Ils suivent l'exemple `01-gestion-des-sessions` du chapitre 8 (session,
`password_hash()` / `password_verify()`, redirections vers la connexion et la
page 403), dans la structure orientée objet du projet.

Avant la génération, l'outil a lu le chapitre 8 et vérifié ce qui était
enseigné (`session_regenerate_id()` et `rowCount()` non utilisés, question 7).
Il a ensuite testé les trois rôles (visiteur, utilisateur, administrateur), les
erreurs de formulaire, les accès interdits et un nom d'utilisateur malveillant
(tableau du § 8.3). J'ai relu le code pour pouvoir l'expliquer et le faire
évoluer.

### Étape 9 – Envoi des e-mails (09.12.2026)

J'ai utilisé Claude Code (Anthropic) pour générer la classe `Mails\Mailer`,
l'envoi des e-mails dans `register.php` et `admin-spots.php`, les traductions
des e-mails et le modèle `config/mail.ini.example`.

Ces éléments répondent au critère « envoi d'e-mails » (voir
l'[étape 9](#étape-9--envoi-des-e-mails-séance-10-09122026)). Ils reprennent
le code du chapitre 10 du cours (configuration `mail.ini`, réglages de
PHPMailer, `htmlspecialchars()` et `nl2br()` pour le corps), placé dans une
classe comme `Database`. PHPMailer a été copié depuis la solution de
l'exercice du cours, sans modification.

Avant la génération, l'outil a lu le chapitre 10, son exemple et sa solution.
Il a ensuite testé avec Mailpit les e-mails dans les deux langues, un motif
contenant du HTML, une action falsifiée et un serveur SMTP arrêté (tableau du
§ 9.7). J'ai relu le code pour pouvoir l'expliquer et le faire évoluer.

Pour la mise en ligne, l'outil a vérifié les identifiants SMTP depuis Docker
(connexion et authentification seulement, sans envoi) et a écrit un script de
diagnostic temporaire, qui a montré que `config/mail.ini` manquait sur le
serveur. Ce script n'est pas versionné et a été supprimé du serveur après
usage.
