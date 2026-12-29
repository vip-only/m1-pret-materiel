# Journal de la séance 4 : MVC fait maison

|  |  |
| :---- | :---- |
| **Numéro ETU** | 3215 |
| **Nom et prénom** | RAZAFINDRABE Mirantsoa Safidy |
| **Date** | 28-12-2026 |
| **Durée réelle** | 4h |
| **Dépôt public** | https://github.com/vip-only/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | 02:05  |
| **Système et version de PHP** | Windows | PHP 8.6.1  |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☑ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☑ | ☐ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☑ |
| Écrire un test automatisé simple | ☐ | ☑ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☑ | ☐ | ☐ | ☐ |
Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.
|Manque de répartitions des architectures| ☐ | ☐ | ☑ | ☐ |
| Création de classes difficiles | ☐ | ☐ | ☑ | ☐ |
|Manque de gestion de role et identification| ☐ | ☑ | ☐ | ☐ |
---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 21:54 | 1 | Complétez les trous pour database.php et modèle Equipement, écriture de requête SQL dans models/équipement| notion de tableau associatif | recherche et utilisation de 'FETCH_KEY_PAIR' |
| 22:14 | 2 | Complétez autoload.php et index.php; mise à jour de init.php; test de 'essai.php' | oubli de la mise à jour de 'init.php' | changement des fonctions et importations changées |
| 22:44 | 3 | Suivi de cahier de charge pour créer: request.php; Router.php; Controller.php; EquipementController; PretControlller (+Pret.php) |  |  |
| 00:07 | 4 | test des modèles sans navigateur: création de base temporaires; fonction vérification de réussite ou échec; les 8 tests à effectuer |  Equipement::tous($recherche) filtre les résultats en échec  | Correction du test + du code |
| 00:41  | 5 | Implementation d'une règle: différence entre dateEmprunt et dateRetour est au max 14 |  |  |
| 01:04 | 6 | Défi B avec la page des retards de retour |  |  |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : quand la fonction n'appartient pas à une instance mais à sa propre classe. Pour éviter la reconnexion pluieurs fois à PDO.  `self::` c'est pour vise une classe alos que `$this->` c'est pour une instance 

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : La fonction de chargeur est appelée quand le fichier de la classe est utilisé.Si le nom du fichier et de la classe ne correspond pas il faut faire attention lors de l'import si on veut importer le fichier ou la classe

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : `erreur()` est en public pour qu'elle puisse etre appelé par les autres codes du projet. Regrouper la validation dans le modele de pret a servi à alléger, le controller 'pretcontroller'

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : les parties avec les views  ne peuvent  pas etre tester. 

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : j'ai changé un fichier 'Pret.php' dans la fonction verifier(); Dans la séance 2 il aurait fallu cherche les conditions de validations dans formulaire.php

---

## 3\. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| Nombre de vérifications écrites et nombre réussies | 8 vérifications; 8 réussis  | oui |
| `grep -rn "Database" app/Controllers app/Views` | vide | oui |
| \`grep \-rnE "echo | \<html | \<div" app/Models\` | vide | oui |
| \`grep \-rnE "\$\_GET | \$\_POST" app/Models app/Views\` | vide |oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302\) |  |  |

---

## 4\. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : fichier 'Pret.php' dans la fonction verifier()  
- **Même modification dans la séance 2 : fichiers concernés** :  les conditions de validations dans formulaire.php mais avec beaucoup de lignes de codes
- **Conclusion sur la séparation des responsabilités** : elle est importante pour une meilleure clarté du code et il y est plus facile de améliorer ou ajouter des regles aux codes

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  Partie 1 
- **Essai seul avant le prompt (durée, résultat)** :  10min , test simple avec fetchAll
- **Prompt envoyé** :  c'est quoi un tableau associatif en PHP, comment l'obtenir
- **Réponse retenue (résumé)** :  ableau associatif est un tableau dont chaque valeur est repérée par une clé que vous choisissez par array_combine
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  test 
- **Apprentissage (une phrase, avec vos mots)** : nouvelle notion et sorte de tableau 

### Échange n° 2

- **Partie / niveau** :  partie 2
- **Essai seul avant le prompt (durée, résultat)** : 13min  
- **Prompt envoyé** : explique ce bout de code: 

```php
spl_autoload_register(function (string $classe): void {
    $prefixe = 'app\\';
    if (!str_starts_with($classe, $prefixe)) {
        return;
    }

    $chemin = __DIR__ . '/' . str_replace('\\', '/', substr($classe, strlen($prefixe))) . '.php';
    if (is_file($chemin)) {
        require $chemin;
    }
});

```
- **Réponse retenue (résumé)** : L'enregistrement; Le filtre  et construction du chemin
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  relecture du code 
- **Apprentissage (une phrase, avec vos mots)** : les etapes d'un autoloader

### Échange n° 3

- **Partie / niveau** :  partie 4
- **Essai seul avant le prompt (durée, résultat)** :  
- **Prompt envoyé** :  comment créer une Base SQLite temporaire sans touché la vrai base dans php?
- **Réponse retenue (résumé)** :  choix entre une base en mémoire, un fichier temporaire et  une copie de vos vraies données; j'ai opté pour un fichier temporaire
- **Réponse rejetée ou modifiée, avec la raison** :  
- **Vérification effectuée (documentation, test, relecture du code)** :  test
- **Apprentissage (une phrase, avec vos mots)** : syntaxe et notion de base temporaire ntamment le ficheir temporaire.

### Échange n° 4

- **Partie / niveau** :  partie 4
- **Essai seul avant le prompt (durée, résultat)** : instaurer la base temporaire 
- **Prompt envoyé** :  quelles sont les étapes pour effectuer des tests sur un projet php?
- **Réponse retenue (résumé)** :  
- **Réponse rejetée ou modifiée, avec la raison** :  PHPUnit, outil existant mais j'ai préféré créer de facon manuelle pour comprendre le comment 
- **Vérification effectuée (documentation, test, relecture du code)** :  test
- **Apprentissage (une phrase, avec vos mots)** : apprentissage des tests sans navigateur en utilisant les modeles

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| 'PHP Fatal error: Uncaught Error: Class "Database" not found in D:\Study\Master1\Harmonisation\seance-04\init.php:10' | Dans init.php, PHP cherche une classe nommée Database mais oublie de l'importation de database | importer 'use App\Core\Database;' | ne pas oublier l'import des classes |
|'Fatal error: Uncaught Error: Class "App\Core\Router" not found in D:\Study\Master1\Harmonisation\seance-04\public\index.php:9 Stack trace: #0 {main} thrown in D:\Study\Master1\Harmonisation\seance-04\public\index.php on line 9' | Faute de casse dans 'autoload.php' | le préfixe doit etre 'App' non 'app' | |
|'PHP Warning:  Constant DB_FILE already defined, this will be an error in PHP 9 in D:\Study\Master1\Harmonisation\seance-04\config\config.php on line 4'| DB_FILE est déja défini dans config.php mais pour les tests je veux me connecter avec la base temporaire | Dans config.php, option pour override DB_FILE | |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  B
- **Démarche suivie** :  création de Pret::enRetard(); ensuite création d'une fonction de controlleur PretControlleur::retards(); ajout de la route dans routes.php; créatuon de la vue 'retards.php'
- **Résultat** (captures dans `journal/seance-04/captures/`) : `journal/seance-04/captures/images.png 
- **Limites constatées** : 

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

modèle: là où on met les regles et les attributs des classes
vue: c'est la partie visible et vu par les utilisateurs
controleur: c'est le pont qui relie un ou plusieurs modele à une vue

**2\. Deux règles de dépendance entre modèle, vue et contrôleur**

les modèles sont indépendantes des vues et des controleurs
les vues ne dependent pas des modeles mais des controleurs

**3\. Rôle du chargeur automatique et association d'une classe à un fichier**
c'est pour éviter d'ecrire les require partout 

**4\. Pourquoi tester un modèle sans passer par le navigateur ?**
c'est pour limiter les couches à tester en s'entenant uniquement aux modèles et aux requetes SQL.

**5\. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**
Une méthode static n'appartient pas à une instance particuliere(ex: dans Database la fonction connexion) mais à une classe contrairement à une méthode d'instance(la fonction formulaire de PretController). 

**6\. Deux limites de ce MVC fait maison**
_ manque de sécurité donnée par la couche de middleWare pour les authentifications.
_ amélioration de la fonction 'rediriger'
---

## 9\. Bilan

- **Une notion maintenant claire** :  La notion de MVC, les classes PHP, comment faire des tests sans navigateur 
- **Une notion encore floue** :  comment fonctionne le router concretement
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  10%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5\)** : 1\.le autoload 2\.le router 3\. rendu des vues (blade) 
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☑ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☑ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☑ |
| Écrire un test automatisé simple | ☐ | ☐ | ☑ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☑ | ☐ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [X] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent  
- [X] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles  
- [X] Numéro ETU renseigné en tête de journal  
- [X] Journal placé dans `journal/seance-04/` du dépôt public  
- [X] Captures dans `journal/seance-04/captures/`  
- [X] Sources placées dans `seance-04/`, commits poussés  
- [X] Tag `seance-04` créé et poussé