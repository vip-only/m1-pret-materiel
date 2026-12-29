# Journal de la séance 5 : Flight PHP

|  |  |
| :---- | :---- |
| **Numéro ETU** | 3215 |
| **Nom et prénom** | RAZAFINDRABE Mirantsoa Safidy |
| **Date** | 29-12-2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/vip-only/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** |  |
| **Système et version de Composer et PHP** | Windows | PHP 8.6.1 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☑ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☑ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☑ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☑ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☑ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4\.
1\.le autoload 2\.le router 3\. rendu des vues (blade) 
---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 21:56 | 1 | Initiation de vendor/autoload |  |  |
| 22:08 | 2 | Mise à jour de index.php et de routes.php pour fonctionner sous flight; transformation des controleurs en classes simple | teste des routes retourne une erreur 500 | dans les fonctions du controller j'ai mis $this->vue au lieu de 'vue'  |
| 23:01 | 3 | Suivi du cahier de charges: mise à jour du routes; et de la fonction  enregistrer et formulaire de PretController|  |  |
| 23:48 | 4 | Tableau de comparaison |  |  |
| 00:12 | 5 |  |  |  |
|  | 6 |  |  |  |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : `composer.lock`: contient les versions des packages utilisés dans le composer. Elle est versionné pour toujours etre à jour vis à vis de changements de packages et reproduire l'environnement. `composer install` c'est pour installer les versions des packages dans 'composer.lock' tandis que `composer update`met à jour vendor et le 'composer.lock'.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : l'objet controleur est créé par Flight. J'ai delclaré detail avec paramètre `int $id` et la page a fait une erreur 500 car dans l'URL est transmis comme un string par le router

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse : Pris en charge: routage, lecture HTTP, gestionnaire d'errreurs, chargeur de classes. Elements restants: connection avec la base de données, les tests, les configurations basiques, l'affichage avec layout.


| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation)|
| Lecture de la méthode et du chemin | la classe Request; fonction methode et chemin | Flight::request() | 15 |
| Correspondance des routes | Tableau de routes(routes.php) + boucle et preg_match dans Router | Flight::route | 40+15= 45 |
| Paramètres d'URL | fonctions REGEX | Paramètres nommés + regex | 0 |
| Lecture de GET et POST | on utilisait $_GET et $_POST | Flight::request()->query et Flight::request()->data | 0 |
| Rendu des vues | Méthode $this->vue() dans Controller | Helper afficher()(flight::render + layout) | 14 |
| Réponses 404 et 405 | Traitement manuel | Flight::map('not found) | 5 |
| Redirection | $this->redirection | Flight::redirect() | |
| Chargement des classes | app/autoload.php | Autoloader Composer PSR-4 | 12 |


**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : La lecture du code source a permi de trouver le bout de code bien détailler et bien plus claire que de lire sa documentation.

---

## 3\. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | index | oui |
| `GET /equipements/2` | detail de l'equipement 2 | oui |
| `GET /equipements/abc` | page d'erreur 404 | oui |
| `GET /equipements/999` | erreur 505 | oui |
| `POST /prets/nouveau` avec des données invalides | message d'erreur | oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | validé | oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) |  | oui |
| `php tests/modeles.php` | les tests sont ok | oui |

---

## 4\. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :  Fichier Route.php avec la fonction: matchURL LIGNE 151-162
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405 NOT ALLOWED 
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : Dans séance 4, la fonctio helper rediriger utilisait déjà header location 303 comme Flight

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  PARTIE 2 
- **Essai seul avant le prompt (durée, résultat)** :  20min
- **Prompt envoyé** :  comment fonctionne la fonction vue utilisé dans controller dans flighpt php?
- **Réponse retenue (résumé)** :  la « vue » sert à séparer la logique (contrôleur) de l'affichage (HTML). Le contrôleur prépare les données, puis la vue les affiche. + exemple d'utilissation
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** : test  
- **Apprentissage (une phrase, avec vos mots)** : utilisation de vue et enlevé this devant vue 

### Échange n° 2

- **Partie / niveau** :  PARTIE 3
- **Essai seul avant le prompt (durée, résultat)** :  
- **Prompt envoyé** :  qu'est ce que c'est et comment on crée Gérée avec Flight::map('notFound', ...) dans flight php?
- **Réponse retenue (résumé)** :  personnalisation de l'erreur 404
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** : test  
- **Apprentissage (une phrase, avec vos mots)** : où mettre Flight::map('notFound', ...) et pourquoi l'utiliser

### Échange n° 3

- **Partie / niveau** :  partie 6
- **Essai seul avant le prompt (durée, résultat)** :  8min
- **Prompt envoyé** :  c'est quoi Flight::group et comment ça fonctionne?
- **Réponse retenue (résumé)** :  c'est le regroupement des routes qui ont un préfixe commun dans notre cas 'prets/' avec 2 méthodes 
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** : test  
- **Apprentissage (une phrase, avec vos mots)** : Il existe 2 façcons différentes de faire des groupes de routes


### Échange n° 4 

- **Partie / niveau** :  partie 6
- **Essai seul avant le prompt (durée, résultat)** :  
- **Prompt envoyé** :  comment construit une ligne de journal en UTC comme dans les log?
- **Réponse retenue (résumé)** :  utiliser gmdate(), qui donne toujours l'heure UTC
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** : test 
- **Apprentissage (une phrase, avec vos mots)** : gmdate() est une fonction qui retourne l'heure UTC peut importe le fuseaux horaires où je me trouve ou les serveurs


*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  B Groupe de routes et filtre
- **Démarche suivie** :  Regroupement des routes dans routes.php /prets;  
- **Résultat** (captures dans `journal/seance-05/captures/`) : 'journal/seance-05/captures/images.png', journalisation du groupe de 'prets/'  
- **Limites constatées** : l'écriture se fait de facon synchrone 

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Apport de Composer à un projet PHP**
Composer permet de reproduire les dépendances et gere le chargment des classes
**2\. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**
`composer.lock` permet de regénérer vendor var on y trouver les versions des packages de vendor lors du compsoer install
**3\. Comment Flight associe-t-il une route à une méthode de contrôleur ?**
par Flight::route()
**4\. Un comportement de Flight qui a différé de votre routeur de la séance 4**
Redirection par défaut
**5\. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**
_ connexion avec la base de donnée
_ les tests sans navigateur
**6\. Une raison d'utiliser un micro-framework et une raison de s'en passer**
le micro-framework permet d'avoir moins de lignes de codes sur ton projet mais tu dois suivre les syntaxes et les regles d'utilisations de ce dernier à la lettre
---

## 9\. Bilan

- **Une notion maintenant claire** :  lecture HTTP, role de composer, role du chargeur de classes, capacité d'un micro-framework
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) : 15% 
- **Résultat de l'installation de Docker (pour la séance 6\)** : 1\. 2\. 3\.  
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☑ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☑ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☑ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☑ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☑ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [X] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent  
- [X] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré  
- [X] Numéro ETU renseigné en tête de journal  
- [X] Journal placé dans `journal/seance-05/` du dépôt public  
- [X] Captures dans `journal/seance-05/captures/`  
- [X] Sources placées dans `seance-05/`, commits poussés  
- [ ] Tag `seance-05` créé et poussé