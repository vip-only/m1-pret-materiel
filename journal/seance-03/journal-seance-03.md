# Journal de la séance 3 : point d'entrée unique et routage

|  |  |
| :---- | :---- |
| **Numéro ETU** | 3215  |
| **Nom et prénom** | RAZAFINDRABE Mirantsoa Safidy |
| **Date** | 27-12-2026 |
| **Durée réelle** |3h30  |
| **Dépôt public** | https://github.com/vip-only/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | 28-12-2026 00:30 |
| **Système et version de PHP** | Windows | PHP 8.6.1 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☑ | ☐ |
| Écrire une expression régulière simple | ☐ | ☑ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☑ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☑ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☑ | ☐ |
| La non séparation du code de l'affichage et des fichiers de fonctions php.|  ☐ | ☐ | ☑ | ☐ |
|Manque de factorisation du code.|  ☐ | ☐ | ☑ | ☐ |
Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 21:04 | 1 | Mis en place public/index.php comme point d'entrée unique, codé chemin_courant() et déplacé la config/PDO dans src/ | Je ne comprenais pas pourquoi l'URL n'affichait pas la fin après ? et comment garder une seule connexion PDO | J'ai isolé le chemin avec parse_url + rtrim, et j'ai gardé la connexion dans une variable statique dans connecter() |
| 21:26 | 2 | Ecrit src/routes.php et src/router.php pour associer méthode HTTP, regex et action, puis testé quelques routes. | J'ai eu du mal avec les regex et à distinguer quand renvoyer 404 ou 405 | Vérification si le chemin matchait au moins une route ($chemin_connu), puis comparé la méthode avant d'appeler l'action. |
| 22:00 | 3 | J'ai déplacé les pages vers src/actions.php et templates/, avec vue() (extract, ob_start, ob_get_clean) et url() |  |  |
| 23:15 | 4 | Teste des routes avec le navigateur/curl |  |  |
| 23:43 | 5 | Teste de mettre la base dans public/ puis de la remettre dans data/  |  |  |
| 00:03 | 6 | Défi B: Message de confirmation avec session flash |  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant 'rtrim', la route '/equipements/' avait comme chemin '/equipements/'.Après 'rtrim', '/equipements/' a comme chemin '/equipement/'. 'public' est la racine car le point d'entrée de l'application est 'index.php' qui se trouve dans 'public'.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : on distinge 405 et 404 pour savoir à quelle erreur on a à faire. l'intérêt de convertir les paramètres en entiers à cet endroit est pour que l'on convertisse uniquement qu'une fois avant de l'envoyer aux actions.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Seul index.php est accessible. Les anciennes pages contenait des fonctions bdd(requetes), un HTML complet, un appel include de header et footer pareil pour toutes les pages

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : les fichiers sensibles ne devraient pas se trouver dans le repertoire 'public/'

---

## 3\. Tests du routeur (partie 4\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | HTTP/1.1 200 OK + rendu HTML de l'index  | oui |
| `GET /equipements/` |HTTP/1.1 200 OK + rendu HTML de la lsite des équipements  | oui |
| `GET /equipements/3?q=x` |HTTP/1.1 200 OK + rendu HTML des details de l'équipement num 3  | oui |
| `GET /equipements/999` |   HTTP/1.1 404  Not Found + rendu HTML de l'erreur  | oui |
| `GET /equipements/abc` |  HTTP/1.1 404  Not Found + rendu HTML de l'erreur  | oui |
| `POST /equipements` | HTTP/1.1 405 Method Not Allowed + rendu HTML de l'erreur  | oui |
| `GET /prets/3/retour` | HTTP/1.1 405 Method Not Allowed | oui |
| `POST /prets/3/retour` (prêt déjà rendu) | HTTP/1.1 405 Method Not Allowed | oui |
| `GET /index.php` |  HTTP/1.1 404  Not Found + rendu HTML de l'erreur  | oui |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :  [localhost:8000](http://localhost:8000/pret.sqlite), le pret.sqlite  est téléchargé
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :  pour `/src/db.php`, `/templates/layout.php` et `/data/pret.sqlite` : HTTP/1.1 404  Not Found  
- **Explication du risque** : le repertoire 'public' peut etre vu directement pas le serveur HTTp, mettre le sqlite dans 'public' expose la bdd.
- **Règle d'architecture retenue** : seul 'index.php' le point d'entrée devrait etre exposé dans 'public'

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  partie 2, niveau 1 
- **Essai seul avant le prompt (durée, résultat)** :  10min
- **Prompt envoyé** : Quelle fonction du langage PHP qui permet de vérifier si une chaîne de caractères correspond à un motif précis ou utiliser pour faire correspondre  méthode HTTP et un motif de chemin à une fonction  
- **Réponse retenue (résumé)** :  si c'est pour vérifier une chaîne correspond à un motif 'preg_match' et pour Faire correspondre méthode HTTP + motif de chemin à une fonction (routage), on compare $_SERVER['REQUEST_METHOD'] et le chemin extrait via parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
- **Réponse rejetée ou modifiée, avec la raison** :  réponse 2 rejetée 
- **Vérification effectuée (documentation, test, relecture du code)** :  test et relecture du code
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :  partie 3 niveau 2
- **Essai seul avant le prompt (durée, résultat)** :  
- **Prompt envoyé** :  explique moi les roles et objectif de  Elle utilise extract, ob_start et ob_get_clean.
- **Réponse retenue (résumé)** : extract: transformer les clés d'un tableau en variables,  ob_start: écrit dans un tampon mémoire ce qui est interépté par le navigateur; ob_get_clean(): récupérer le tampon et l'arreter
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  documentation +test
- **Apprentissage (une phrase, avec vos mots)** : connaissance de nouvelles fonctions PHP

### Échange n° 3

- **Partie / niveau** :  partie 6 défi
- **Essai seul avant le prompt (durée, résultat)** :  9min
- **Prompt envoyé** :  comment  utiliser session de php pour affiché des notifications ou mssage de réussite
- **Réponse retenue (résumé)** :  on utilise le motif des messages flash (flash messages) avec $_SESSION
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  test
- **Apprentissage (une phrase, avec vos mots)** :



*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Redirection vers `http://prets/nouveau` *(hors `localhost:8000`)* | Construction d'URL ou de redirection sans la parteie localhost et port | Forcer un chemin absolu à la racine (`'/' . ltrim($chemin, '/')`) dans `rediriger()` / `url()` et vérifier les routes `POST`. | mise à jour de la fonction de la génération d'URL/redirection dans helpers et tester avec l'onglet Réseau (en-tête `Location`). |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  B
- **Démarche suivie** :  il faut start la session dans index.php ensuite créer une fonction setter et getter de la session flash suivi de setter la session en cas de succes du pret et une lecture du flash dans detail des equipements
- **Résultat** (captures dans `journal/seance-03/captures/`) : journal/seance-03/captures/image.png 
- **Limites constatées** : 

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**
le point d'entrée unique est un fichier dans notre cas 'publiic/index.php', vers lequel le serveur web dirige toutes les requetes HTTP. 
Séparation du code et de l'architecture HTML, eviter d'appeler directement le fichier dans l'URL
**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**
Pour protéger les autres fichiers pus sensibles à l'expossition.
**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**
404: la ressource ou URL demandé n'existe pas.
4405: la ressource ou URL demandé existe mais la méthode est non authorisé.
**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**
ob_start: écrit dans un tampon mémoire ce qui est interépté par le navigateur; ob_get_clean(): récupérer le tampon et l'arreter
**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**
les SQL dans les actions non dans des répertoires dédiés, les roles de routes et actions sont encore pas bien divisés
---

## 9\. Bilan

- **Une notion maintenant claire** : le point d'entrée unique; distiction entre erreurr 404 et 405; le message flash avec session 
- **Une notion encore floue** :  les fonctions sur les url et chemiin courants
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `$_SERVER['REQUEST_URI']`  
- **Part du travail assistée par l'IA** (estimation en %) :  10%
- **Trois limites de mon code actuel (pour la séance 4\)** : 1\.Requêtes SQL ou logique métier dans actions(manque de répartition) 2\.Création de classes difficiles 3\.  Manque de gestion de role et identification
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☑ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☑ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☑ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☑ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☑ |

---

## 10\. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application  
- [X] Aucun fichier PHP hors de `public/index.php` n'est accessible directement  
- [X] Numéro ETU renseigné en tête de journal  
- [X] Journal placé dans `journal/seance-03/` du dépôt public  
- [X] Captures dans `journal/seance-03/captures/`  
- [X] Sources placées dans `seance-03/`, commits poussés  
- [ ] Tag `seance-03` créé et poussé