# FULLGAS — Application de gestion automobile

![Symfony](https://img.shields.io/badge/Symfony-8.1-black?logo=symfony)
![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![Doctrine](https://img.shields.io/badge/Doctrine-ORM-orange)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![Status](https://img.shields.io/badge/Status-En%20ligne-success)

**FULLGAS** est une application web de présentation et de gestion d'un parc automobile, développée dans le cadre de mon examen de **Symfony et de Programmation Orientée Objet (POO)** au sein de l'EPSE.

L'objectif de ce projet est de mettre en pratique les connaissances acquises durant ma formation, notamment la programmation orientée objet en PHP, l'utilisation du framework Symfony, la gestion des entités avec Doctrine ORM et l'organisation du code selon une architecture MVC.

J'ai également souhaité aller au-delà des notions abordées en cours en explorant et en intégrant certaines fonctionnalités supplémentaires de PHP et Symfony, dans le but d'améliorer la fiabilité, la cohérence et la maintenabilité de l'application.

C'est notamment le cas des **énumérations PHP (Enums)**, associées à Doctrine grâce à l'option `enumType`. J'ai choisi cette approche pour la gestion du carburant, car il s'agit d'une caractéristique commune à l'ensemble des véhicules. En définissant une liste de valeurs prédéfinies, je peux éviter les saisies libres et garantir une meilleure uniformité des informations enregistrées.

J'ai également découvert l'intérêt des **DocBlocks**, une convention de documentation utilisée en PHP. Je les ai employés pour documenter certaines méthodes de mon application, particulièrement celles que j'ai personnalisées dans mon `CarsRepository`. Cette documentation permet de préciser le rôle des méthodes, leurs paramètres éventuels et les types de données retournés. Mon IDE interprète ces informations afin de faciliter la lecture et l'utilisation du code.

**Application en ligne :** [https://fullgas.mvne.me](https://fullgas.mvne.me)

---

## Présentation du projet

FULLGAS permet de présenter un ensemble de véhicules à travers une interface dédiée à une concession automobile.

Chaque véhicule possède une fiche détaillée regroupant ses caractéristiques techniques, ses informations commerciales, sa description ainsi que plusieurs images permettant de visualiser le véhicule.

L'application s'appuie sur une base de données relationnelle pour centraliser les informations et faciliter leur récupération.

Le développement repose sur une séparation des responsabilités entre les entités, les repositories, les contrôleurs et les templates Twig.

## Technologies utilisées

| Technologie | Utilisation |
|---|---|
| PHP 8.4 | Langage de programmation |
| Symfony 8.1 | Framework PHP |
| Doctrine ORM | Mapping objet-relationnel et gestion des données |
| MySQL | Base de données relationnelle |
| Twig | Moteur de templates |
| HTML5 / CSS3 | Structure et présentation |
| Bootstrap 5.3 | Framework CSS |
| JavaScript | Interactions côté client |
| Webpack Encore | Compilation des ressources front-end |
| Git / GitHub | Gestion de versions et dépôt du code source |

---

## Développements techniques

### 1. Programmation orientée objet et entités Doctrine

La structure de l'application repose sur plusieurs entités permettant de représenter les données et leurs relations.

L'entité `Cars` centralise les informations relatives à chaque véhicule :

- Marque et modèle
- Image de couverture
- Kilométrage
- Prix
- Nombre de propriétaires précédents
- Cylindrée et puissance
- Type de carburant
- Année de mise en circulation
- Transmission
- Description et équipements

Une seconde entité, `CarImage`, permet de gérer les images supplémentaires associées aux véhicules.

La relation entre ces deux entités est définie avec Doctrine grâce à une association `OneToMany` / `ManyToOne`, permettant d'associer plusieurs images à un même véhicule.

Cette organisation permet de structurer les données et de représenter les relations entre les objets au sein de l'application.

### 2. Validation des données avec Symfony Validator

Afin de contrôler la cohérence des informations saisies avant leur enregistrement, j'ai intégré des contraintes de validation directement au niveau de mes entités à l'aide des attributs Symfony Validator.

Les principales contraintes utilisées sont :

| Contrainte | Rôle |
|---|---|
| `NotBlank` | Vérifie qu'une valeur n'est pas vide. |
| `Positive` | Impose une valeur strictement positive. |
| `PositiveOrZero` | Autorise zéro, mais interdit les valeurs négatives. |
| `Range` | Définit une plage de valeurs autorisées. |

Ces validations permettent notamment de contrôler les kilomètres, le prix, le nombre de propriétaires, la cylindrée, la puissance et l'année du véhicule.

Les contraintes sont définies au niveau des entités, puis appliquées lors du processus de validation des données. Elles permettent ainsi de détecter les valeurs qui ne respectent pas les règles définies avant de poursuivre leur traitement et leur enregistrement.

### 3. Utilisation des Enums PHP et de Doctrine

Pour la gestion du carburant, j'ai choisi d'utiliser une énumération native PHP appelée `Carburant`.

Cette fonctionnalité, qui n'avait pas été abordée durant les cours, m'a permis d'explorer une autre manière de gérer les valeurs possibles d'une propriété.

Le carburant étant une caractéristique commune à tous les véhicules, il m'a semblé pertinent de définir une liste de valeurs prédéfinies plutôt que de laisser l'utilisateur saisir librement cette information.

L'énumération est associée à mon entité `Cars` grâce à l'option `enumType` de Doctrine :

```php
enumType: Carburant::class
```

Cette option permet à Doctrine de convertir automatiquement les valeurs entre l'énumération PHP et leur représentation dans la base de données, à condition d'utiliser une énumération adossée à des valeurs (`string` ou `int`).

Cette approche apporte un typage plus strict au niveau de l'application et contribue à uniformiser les données enregistrées. Associée à une sélection de valeurs prédéfinies dans le formulaire, elle permet également de limiter les erreurs de saisie.

### 4. Repositories et récupération des données

Afin de centraliser les opérations de récupération des données, j'ai personnalisé mon `CarsRepository` en y intégrant deux méthodes dédiées :

- **`findAllCars()`** : récupère l'ensemble des véhicules présents dans la base de données.
- **`findOneById()`** : permet de retrouver un véhicule précis à partir de son identifiant.

Ces méthodes permettent d'adapter la récupération des données aux besoins de l'application.

Elles facilitent leur utilisation depuis les contrôleurs et contribuent à conserver une séparation claire entre les requêtes vers la base de données et la logique de traitement des contrôleurs.

Cette organisation rend également le code plus lisible et plus facile à faire évoluer.

### 5. Documentation du code avec DocBlocks

J'ai également utilisé les DocBlocks, une convention de documentation employée en PHP, afin de documenter certaines méthodes de mon application.

Cette pratique concerne particulièrement les méthodes personnalisées de mon `CarsRepository`, notamment `findAllCars()` et `findOneById()`.

Les DocBlocks permettent notamment de préciser :

- Le rôle et le fonctionnement d'une méthode.
- Les paramètres qu'elle accepte, grâce à `@param`.
- Le type de données qu'elle retourne, grâce à `@return`.

Mon IDE interprète ces informations afin de fournir des indications contextuelles lors de l'utilisation des méthodes.

Cette documentation complète les déclarations de types natives de PHP et facilite la compréhension du code, notamment lorsque l'on travaille avec des méthodes personnalisées.

Elle contribue ainsi à améliorer la lisibilité et la maintenabilité du projet.

### 6. Architecture MVC et templates Twig

L'application s'appuie sur une organisation de type MVC (Modèle-Vue-Contrôleur).

- **Modèle :** les entités Doctrine représentent les données et leurs relations.
- **Contrôleur :** les contrôleurs gèrent les requêtes, récupèrent les données nécessaires et déterminent les réponses à retourner.
- **Vue :** les templates Twig assurent l'affichage des informations et la présentation des pages.

Cette organisation permet de séparer les responsabilités et de faciliter l'évolution de l'application.

---

## Sécurité et déploiement

L'application est hébergée sur **InfinityFree**, avec le sous-domaine `fullgas.mvne.me`.

Plusieurs mesures ont été mises en place pour protéger l'application lors de son déploiement.

### Certificat SSL et HTTPS

Un certificat SSL a été mis en place par l'intermédiaire de l'hébergeur InfinityFree.

Le fichier `.htaccess` a été configuré afin de forcer la redirection des connexions HTTP vers HTTPS.

Cela permet aux visiteurs d'accéder à l'application via une connexion chiffrée.

### Protection des fichiers d'environnement

Les fichiers `.env` contiennent des informations propres à l'environnement d'exécution de l'application, notamment les paramètres de connexion à la base de données.

Compte tenu des contraintes de l'hébergement, ces fichiers sont présents dans l'espace `htdocs`. Des règles de protection ont donc été ajoutées dans le fichier `.htaccess` afin d'interdire leur consultation directe depuis un navigateur.

**Test de la protection :** [https://fullgas.mvne.me/.env.dev](https://fullgas.mvne.me/.env.dev)

Une réponse HTTP `403 Forbidden` est renvoyée lors de cette tentative d'accès, indiquant que la consultation du fichier est interdite depuis le navigateur.

Cette mesure bloque l'accès HTTP direct aux fichiers concernés. Elle ne remplace toutefois pas un stockage des fichiers sensibles en dehors de la racine publique du serveur.

### Protection du dépôt GitHub

Pour des raisons de sécurité, aucune variable d'environnement, aucun identifiant de connexion et aucun secret de production ne sont destinés à être partagés dans ce dépôt GitHub.

Le fichier `.gitignore` est configuré pour exclure les fichiers sensibles et les éléments qui ne doivent pas être versionnés, notamment :

- Les fichiers `.env` et leurs variantes locales.
- Les fichiers de configuration contenant des secrets.
- Le dossier `vendor/`.
- Le dossier `var/`.
- Les dépendances et ressources générées localement.

Le dépôt est destiné à contenir le code source nécessaire à la consultation du projet, sans exposer les informations confidentielles utilisées en production.

---

## Hébergement et mise en production

| Élément | Information |
|---|---|
| Hébergeur | InfinityFree |
| Domaine | fullgas.mvne.me |
| Environnement | Production |
| Protocole | HTTPS |
| Certificat SSL | InfinityFree |
| Gestion de versions | Git / GitHub |

**Accéder à l'application :** [https://fullgas.mvne.me](https://fullgas.mvne.me)

---

## Objectifs pédagogiques et compétences développées

Ce projet m'a permis de consolider plusieurs compétences liées à la programmation orientée objet et au développement avec Symfony :

- Structuration d'une application PHP selon les principes de la POO.
- Création et gestion d'entités Doctrine.
- Mise en place de relations entre entités.
- Utilisation et personnalisation des repositories.
- Documentation du code avec les DocBlocks.
- Validation des données avec Symfony Validator.
- Utilisation des énumérations natives PHP.
- Utilisation du mapping des Enums avec Doctrine.
- Organisation des contrôleurs et des routes Symfony.
- Utilisation de Twig pour la présentation des données.
- Gestion des ressources front-end avec Webpack Encore.
- Déploiement d'une application Symfony sur un hébergement distant.
- Configuration du HTTPS et protection des fichiers sensibles.

Au-delà de l'application elle-même, FULLGAS représente également une démarche d'apprentissage autonome : certaines fonctionnalités ont été recherchées, étudiées et intégrées personnellement afin d'approfondir les connaissances acquises durant la formation.

---

## Informations sur le projet

| Information | Détail |
|---|---|
| Nom du projet | FULLGAS |
| Cadre | Examen Symfony & Programmation Orientée Objet |
| Établissement | EPSE |
| Langage principal | PHP |
| Framework | Symfony 8.1 |
| Hébergement | InfinityFree |
| Dépôt | GitHub |

---

**FULLGAS — Un projet de mise en pratique de Symfony et de la programmation orientée objet.**