# QCM en ligne<!-- omit in toc -->

## Sommaire <!-- omit in toc -->

- [Pré-requis](#pré-requis)
- [Objectif](#objectif)
- [Comment rendre le projet](#comment-rendre-le-projet)
- [Fonctionnalités](#fonctionnalités)
  - [Fonctions à compléter /14](#fonctions-à-compléter-14)
  - [Interfaces à compléter /6](#interfaces-à-compléter-6)

## Pré-requis

Vous devez avoir PHP d'installé sur votre machine. Vous devez savoir écrire des algorithmes en PHP (variables, conditions, boucles), comment intéragir avec l'utilisateur.ice dans le terminal et comment écrire et lire des fichiers.

Vous devez également avoir une AMP-stack (wamp, xampp, lamp) d'installé sur votre machine pour pouvoir exécuter votre application sur un serveur web Apache.

## Objectif

Votre but est de compléter le code qui vous a été fourni pour construire une application de QCM.

**Fonctionnement :**

- on arrive sur la page d'accueil `index.php`
- on clique sur le bouton `nouvelle partie` et on est redigiré vers la page `questions.php`
- des questions de culture générale sont séléctionnées aléatoirement parmi une liste (`data/questions.json`)
- elles sont enregistrées dans un fichier `game/questions.json`
- les questions sont affichées une par une dans un formulaire
- lorsqu'on répond à une question, on est redirigé vers une page cachée `answers.php`
- la réponse et la question correspondante sont enregistrées dans un fichier `game/answers.json`
- on est redirigé vers la page `questions.php` et la nouvelle question est affichée
- lorsque toutes les questions ont été répondues, on est redirigé vers la page `score.php`
- le score de bonnes réponse est affiché
- en dessous sont affichées toutes les questions, avec la réponse qu'on a choisi, quelle est la bonne réponse et quelles sont les mauvaises réponses.

## Comment rendre le projet

- envoyer le lien de votre repository avec votre code
- envoyer un zip contenant votre projet modifié

## Fonctionnalités

### Fonctions à compléter /14

Il y a 14 fonctions à compléter dans les fichiers `modeles/questions.php`, `modeles/answers.php`, `modeles/score.php`.

### Interfaces à compléter /6

Il y a des commentaires à remplacer par du code dans les fichiers `questions.php`, `answers.php`, `score.php`.

Le code ne doit servir qu'à appeler les fonctions des fichiers `modeles` pour récupérer les données à afficher sur les pages, et à gérer les redirections de page.

Ce qui n'est pas commenté ne doit pas être modifié.
