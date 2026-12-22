# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | 3215 |
| **Nom et prénom** | RAZAFINDRABE Mirantsoa Safidy |
| **Date** | 22-12-2026 |
| **Durée réelle** | 3h |
| **Dépôt public** | https://github.com/vip-only/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | 17:23 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☑ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☑ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☑ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☑ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☑ | ☐ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 14:21 | 1 | Remplir les trous de la page liste.html |  |  |
| 14:31 | 2 | Remplir les trous de la page formulaire.html | Hésitation entre type "text" et "email" sur l'input de email |  |
| 14:35 | 3 | Réponses aux questions du Tp | je n'ai pas compris la question 4 au premier abord |  |
| 14:44 | 4 |  clic sur un label et observer le focus.
 |  |  |
| 14:55 | 5 | Mise en forme de la Navigation |  |  |
| 15:15 | 6 | Mise en page | pour centrer, j'ai utilisé "align-items-center" c'était mal centré | Ajout de d-flex flex-column |
| 15:27 | 7 | Tableau |  |  |
| 15:35 | 8 | Actions  |  |  |
| 15:42 | 9 | Formulaire |  |  |
| 15:54 | 10 | Bouton |  |  |
| 15:57 | 11 | Pied de page |  |  |
| 16:00 | 12 | Extension |  |  |
| 16:10 | 13 | Partie 5 · Niveau 2, semi-guidé : la page détail  |  |  |
| 16:23 | 14 | Partie 6 · Niveau 3, choix: mode sombre |  |  |
| 16:39 | 15 | Remplir le journal |  |  |
| 17:00 | 16 | Auto-évaluation |  |  |
### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : c'est pour que la page possède la meme taille de zoom, on voit initial-scale=1. Il est mieux de séparer 'thead' de 'tbody' pour que le titre de la 'table' soit mise en valeur par rapport au corps du tableau.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : 'id'est un identifiant unique alors que 'name' : nom du champ. Si on fait un submit du formulaire PHP se servira de 'name' pour avoir la valeur du champ.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Elle s'est replié entre 998px et 992px. La classe est qui commande est "navbar-expand-lg"

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : PARTIE 3: navigation  
- **Essai seul avant le prompt** (durée, résultat) :  
- **Prompt envoyé** :  comment on ajoute "bouton de repli sur mobile" avec navbar-toggle sur html et bootstrap 5
- **Réponse retenue** (résumé) :  la classe navbar-toggle de Bootstrap 3 n'existe plus : elle a été remplacée par navbar-toggler
- **Réponse rejetée ou modifiée**, avec la raison :  
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : test dans le navigateur 
- **Apprentissage** (une phrase, avec vos mots) : je pensais qu'il serait difficile de créer un bouton de repli et qu'on aurait besoin de condition mais il existe une solution bootstrap

### Échange n° 2

- **Partie / niveau** : PARTIE 3: mise en forme  
- **Essai seul avant le prompt** :  5min, la page est centrée sur l'horizontal et le vertical mais sans respecter l'alignement d'origine
- **Prompt envoyé** : je veux centrer mon main mais ce n'est pas bien aligné sur l'horizontal: <main class="container d-flex flex-column align-items-center"> 
- **Réponse retenue** :  Ajout de "d-flex flex-column" dans class
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  test dans le navigateur 
- **Apprentissage** : il est important d'utiliser flex pour que les elements se placent correctement

### Échange n° 3

- **Partie / niveau** :  Défi
- **Essai seul avant le prompt** :  
- **Prompt envoyé** :  comment utiliser data-bs-theme="dark" pour rendre le theme sombre sur un fichier html à travers une fonction js?
- **Réponse retenue** :  Pour activer ou basculer data-bs-theme="dark" via une fonction JavaScript, tu modifies l'attribut sur document.documentElement 
- **Réponse rejetée ou modifiée** : Pour activer le thème sombre natif de Bootstrap 5.3+, ajoute simplement l'attribut data-bs-theme="dark" sur une balise HTML. 
- **Vérification effectuée** :  test dans le navigateur 
- **Apprentissage** : j'ai appris l'existence de "documentElement.setAttribute("data-bs-theme", "dark")"

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  A
- **Démarche suivie** :  création du fichier theme.JS pour y mettre le code javascript. Créer un bouton pour le changement de thème dans la liste.html, et faire une fonction pour uniquement changer le statut du theme (dark ou clair). Ensuite, ajoute de setAttribute de 'data-bs-theme" 
- **Résultat** (captures dans `journal/seance-01/captures/sombre.png`) :  
- **Limites constatées** : les pastilles des états ne sont pas touché par le mode sombre

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
| :---- | :---- | :---- |
| Nombre de classes sur la page liste |  |  |
| Lisibilité du HTML |  |  |
| Rapidité pour obtenir un premier résultat |  |  |
| Liberté de personnalisation |  |  |

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**: 
_ balise header: pour l'en-tete 
_ balise nav: pour la création de navigation
_ balise main: pour y mettre le corps de la page
_ balise footer: la section du pied de la page

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**
c'est pour montrer que le 'label' et le champ(input, select) soit associé  et c'est une bonne pratique pour l'accesssibilité

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**
"col-md-6" à 500px: les 2 colonnes sera pas parallèles horizontalement contrairement à 900px

**4\. Différence entre `container` et `container-fluid`**


**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**
priorité sur bootstrap car elle est plus facile à utiliser et à réuutiliseer dans d'autres projets avec Bootstrap

**6\. Intérêt et coût d'un framework CSS**
l' interet serait d'avoir une page esthétiquement finie, rapidité sur la mise en page et mise ene forme
cout: trouver un framework qui convienne aux besoins, les frameworks sont souvent encombrants et lourds, on ne peut pas personnaliser 
---

## 7\. Bilan

- **Une notion maintenant claire** : l'importances des structures HTML
- **Une notion encore floue** :  le calcul des colonnes md et px avec bootstrap
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : <button type="button"
                class="navbar-toggler"
                data-bs-toggle="collapse"
                data-bs-target="#menu"
                aria-controls="menu"
                aria-expanded="false"
                aria-label="Basculer la navigation">
            </button> 
- **Part du travail assistée par l'IA** (estimation en %) :  20% (surtout la dernière partei sur le défi)
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ☑ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☑ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☑ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☑ | ☐ |
| Tests responsive | ☐ | ☐ | ☑ | ☐ |

---

## 8\. Liste de contrôle avant rendu

- [X] Pages validées sans erreur  
- [X] Numéro ETU renseigné en tête de journal  
- [X] Journal placé dans `journal/seance-01/` du dépôt public  
- [X] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [X] Sources placées dans `seance-01/`, commits poussés  
- [X] Tag `seance-01` créé et poussé