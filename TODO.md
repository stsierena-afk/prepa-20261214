# TODO — TP Préparation Examen (Décembre 2026)

**Coopérative de livraison à moto, Antananarivo** — PHP Flight MVC, MySQL ou PostgreSQL

## Consignes de remplissage

- Ce fichier est à placer à la racine du dépôt Git du groupe, sous le nom `TODO.md`.
- Cocher chaque case terminée : `[ ]` devient `[x]`.
- Renseigner la colonne **Statut** : `À faire`, `En cours`, `Fait` ou `Bloqué`.
- Renseigner la colonne **Qui** avec le prénom de la personne responsable.
- Faire un commit à chaque étape cochée, puis pousser sur le dépôt (`git push`) afin de rendre l'avancement visible.
- Indiquer en dernière colonne le point bloquant éventuel ou une remarque courte.

## Identification du groupe

| Champ | Valeur |
|---|---|
| Étudiant 1 : nom, prénom | SAM TSIERENA Zarlin |
| Étudiant 1 : numéro étudiant | 4973 |
| Étudiant 1 : user Git | stsierena-afk |
| Étudiant 2 : nom, prénom | RANDRIANOELINARIVO Anderson Fanaja |
| Étudiant 2 : numéro étudiant | 5021 |
| Étudiant 2 : user Git | anderson3234 |
| SGBD choisi (MySQL ou PostgreSQL) | MySQL |
| Lien du dépôt Git | https://github.com/stsierena-afk/prepa-20261214.git |
| Date de dernière mise à jour | 14/12/2026 |

## Avancement global

| Partie | Progression (cases cochées / total) |
|---|---|
| 0. Préparation | 2 / 6 |
| 1. Conception de la base | 8 / 8 |
| 2. Jeu de données de test | 6 / 6 |
| 3. Saisie des tournées | 5 / 5 |
| 4. Requêtes : bénéfices et rentabilité | 6 / 6 |
| 5. Pannes et disponibilité | 4 / 5 |
| 6. Salaire des livreurs | 6 / 7 |
| 7. Application web (Flight MVC) | / 7 |
| 8. Finalisation | / 5 |

---

## 0. Préparation


| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Dépôt Git créé et partagé avec l'enseignant |Tsierena | Fait | |
| [x] | Projet Flight MVC installé (`composer install`) et page d'accueil affichée |Anderson | Fait | |
| [x] | Structure MVC en place (`controllers`, `models`, `views`, `config`) | Tsierena| Fait | |
| [x] | Connexion à la base configurée et testée | Tsierena| Fait | |
| [x] | Répartition des tâches entre les deux membres du binôme |Anderson | Fait | |
| [x] | Lecture complète du sujet et liste des questions au besoin | Anderson et tsierena| Fait | |

## 1. Conception de la base de données

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Règles de gestion listées (livreur change de moto d'un jour à l'autre, jamais en cours de tournée) | Zarlin | Fait | Documentées dans docs/conception.md. |
| [x] | Modèle conceptuel de données (MCD) dessiné | Zarlin | Fait | Diagramme Mermaid dans docs/conception.md. |
| [x] | Modèle logique de données (MLD) rédigé | Zarlin | Fait | Décrit dans docs/conception.md; schéma exécutable fourni. |
| [x] | Tables de référence : motos, livreurs, dépôts, zones de livraison | Zarlin | Fait | Création dans database/create_tables.sql. |
| [x] | Distance en km définie par couple (dépôt de départ, zone de livraison) | Zarlin | Fait | Clé unique dépôt-zone et distance dans trajet. |
| [x] | Table des tournées : début, fin, recette, carburant, moto, livreur, dépôt, zone | Zarlin | Fait | Table tournee référencée au trajet. |
| [x] | Table des pannes de moto (date de début, date de fin) | Zarlin | Fait | Table panne et date_fin nullable. |
| [x] | Paramètres du salaire : versement minimum par moto, pourcentages 25 % et 8 % (historisés) | Anderson | Fait | Tables historisées taux_salaire et versement_minimum. |

Livrables de cette partie : schéma (image ou PDF) et script `create_tables.sql` dans le dépôt.

## 2. Jeu de données de test

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Script `insert_data.sql` créé | Zarlin | Fait | database/insert_data.sql. |
| [x] | Au moins 4 motos et 4 livreurs | Zarlin | Fait | 4 motos et 4 livreurs dans le jeu de démonstration. |
| [x] | Au moins 2 dépôts et 4 zones (ex : Analakely, Ivandry) avec distances | Zarlin | Fait | 2 dépôts, 4 zones et 8 trajets distanciés. |
| [x] | Tournées réparties sur au moins 2 mois, avec plusieurs tournées par jour | Zarlin | Fait | Exemples sur octobre, novembre et décembre 2026. |
| [x] | Cas particuliers présents : un livreur sur deux motos à deux jours différents | Zarlin | Fait | Livreur 1 affecté à des motos différentes les 10 et 11 octobre. |
| [x] | Pannes insérées, dont une qui chevauche deux mois | Zarlin | Fait | Panne du 28 novembre au 3 décembre. |

## 3. Saisie des tournées

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Formulaire de saisie : date et heure de début | Anderson | Fait | Champ datetime-local. |
| [x] | Formulaire de saisie : date et heure de fin | Anderson | Fait | Champ datetime-local. |
| [x] | Formulaire de saisie : montant de la recette (frais de livraison encaissés) | Anderson | Fait | Champ numérique recette. |
| [x] | Formulaire de saisie : montant du carburant | Anderson | Fait | Champ numérique carburant. |
| [x] | Contrôle : un livreur ne change pas de moto en cours de tournée, et la fin est postérieure au début | Anderson | Fait | Validation de l’ordre des dates, des chevauchements et du binôme journalier. |

## 4. Requêtes : bénéfices et rentabilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | 1. Liste par jour des motos et du livreur correspondant | Anderson | Fait | Page et requête dans Journal. |
| [x] | 1.a Colonne « kilomètres effectués » | Anderson | Fait | Calcul aller-retour selon la distance définie. |
| [x] | 1.b Colonne « montant recette » | Anderson | Fait | Total journalier affiché. |
| [x] | 1.c Colonne « montant carburant » | Anderson | Fait | Total journalier affiché. |
| [x] | 2. Total du montant bénéfice par moto, avec bénéfice = recette − carburant | Anderson | Fait | Requête dans Benefice. |
| [x] | 3. Total du montant bénéfice par jour | Anderson | Fait | Requête dans Benefice. |
| [x] | 4. Tournées les plus rentables par jour | Anderson | Fait | Classement journalier dans Benefice. |

Livrable : fichier `requetes.sql` contenant les requêtes numérotées comme dans le sujet. Fichier ajouté à la racine du projet.

## 5. Pannes et disponibilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Saisie d'une période de panne pour une moto | Zarlin | Fait | Formulaire de panne. |
| [x] | 1. Motos disponibles à une date donnée (non en panne à cette date) | Zarlin | Fait | Filtre par date. |
| [x] | 2. Taux de pannes par mois et par moto, en pourcentage (base : 25 jours de travail par mois) | Zarlin | Fait | Calcul sur 25 jours. |
| [ ] | Cas testé : panne à cheval sur deux mois | Zarlin | En cours | Panne de démonstration du 28/11 au 03/12 ajoutée; il reste à exécuter le scénario dans l’application. |
| [x] | Résultats vérifiés à la main sur un exemple | Zarlin | Fait | Vérification manuelle du cas de panne: 3 jours / 25 × 100 = 12 % pour chacun des deux mois. |

## 6. Salaire des livreurs

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Saisie du versement minimum par moto | Anderson | Fait | Formulaire historisé des minima ajouté sur la page Salaire. |
| [x] | Versement du jour = total des recettes de la moto pour la journée | Anderson | Fait | Somme journalière par livreur et moto. |
| [x] | Règle : 25 % du versement si versement ≥ minimum | Anderson | Fait | Taux haut historisé. |
| [x] | Règle : 8 % du versement si versement < minimum | Anderson | Fait | Taux bas historisé. |
| [x] | Pourcentages (25 % et 8 %) modifiables depuis l'application | Anderson | Fait | Formulaire de paramètres ajouté à la page Salaire. |
| [x] | Affichage du salaire journalier de chaque livreur | Anderson | Fait | Page Salaire. |
| [ ] | Vérification : après modification des pourcentages, les anciens salaires restent inchangés | Anderson | En cours | L’historique et la date d’effet empêchent une modification rétroactive; le scénario reste à vérifier dans l’application. |

Indice de conception : conserver l'historique des paramètres avec une date d'application, ou enregistrer le pourcentage utilisé au moment du calcul.

## 7. Application web (Flight MVC)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Routes définies et documentées | Anderson | À faire | |
| [ ] | Page liste journalière motos / livreurs (requête 1) | Anderson | À faire | |
| [ ] | Pages bénéfice par moto et bénéfice par jour (requêtes 2 et 3) | Anderson | À faire | |
| [ ] | Page des tournées les plus rentables par jour (requête 4) | Anderson | À faire | |
| [ ] | Pages pannes : saisie, motos disponibles, taux de pannes | Zarlin | À faire | |
| [ ] | Page salaire journalier et page de paramétrage des pourcentages | Anderson | À faire | |
| [ ] | Navigation entre les pages (menu) | Anderson | À faire | |

## 8. Finalisation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Application testée de bout en bout avec le jeu de données | Zarlin et Anderson | À faire | |
| [ ] | Dépôt propre : `create_tables.sql`, `insert_data.sql`, `requetes.sql`, schéma, `README.md` | Zarlin | À faire | |
| [ ] | `README.md` : installation, identifiants de test, répartition du travail | Zarlin et Anderson | À faire | |
| [ ] | Dernier commit poussé avant l'heure limite | Zarlin | À faire | |
| [ ] | Les deux membres du binôme sont capables d'expliquer toutes les requêtes | Zarlin et Anderson | À faire | |

---

## Journal de bord 

| Date | Travail réalisé | Difficultés rencontrées | Prochaine étape |
|---|---|---|---|
| | | | |
| | | | |
| | | | |


