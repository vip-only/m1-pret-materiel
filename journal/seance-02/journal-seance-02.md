# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | 3215  |
| **Nom et prénom** | RAZAFINDRABE Mirantsoa Safidy |
| **Date** | 23-12-2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/vip-only/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | Windows | PHP 8.6.1 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☑ |
| Connexion et requêtes avec PDO | ☐ | ☑ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☑ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☑ | ☐ |
| Échappement et failles XSS | ☑ | ☐ | ☐ | ☐ |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 17:14 | 1 | Compléter les 3 fichiers (schema.sql, inc/db.php, init.php) et initialiser la base SQLite  | Contraintes SQLite  et constantes PDO à ajuster lors de l'initialisation | configurer ERRMODE_EXCEPTION et vérifier la réexécution de php init.php |
| 17:28 | 2 | Alimentation de liste.php depuis SQLite avec pastilles d'état et recherche sur la désignation | Affichage sécurisé des champs et gestion des cas vides | Utiliser e() pour l'échappement, (int) sur l'ID et prévoir le message « Aucun équipement » |
| 18:23 | 3 | création de Formulaire.php | le test 4 a quand meme parmis de prete un objet non disponible | ajouter dans la transaction une reverification de la disponibilité de l'outil |
| 19:32 | 4 |Suivi du cahier de charge de detail.php | Le test 4 a quand même permis de prêter un objet non disponible |Ajouter dans la transaction une revérification de la disponibilité de l'équipement  |
| 20:08| 5 | Factorisation avec inc/header.php et inc/footer.php | Partage de variables entre pages sans duplication de structure |  |
| 20:23| 6 |Reproduction et correction des failles SQLi |Contournement observé avec ' OR '1'='1 en concaténation et exécution de <script> sans échappement  | Remplacer la concaténation par une requête préparée et rétablir e() (htmlspecialchars) |
| 20:58  | 7 | Défi D : tableau de bord sur index.php avec agrégation GROUP BY etat | Confusion entre PDOStatement et tableau, Array to string conversion | Utiliser fetchAll() + array_column() |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Le premier a crée le fichier 'pret.sqlite', et le deuxieme non. Il a le meme role que les gestionnaires d'erreurs comme try/catch. Le fichier n'est pas versionné car il est dans .gitignore donc ignore de git (git status)

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Je ne pense pas qu'il y ait une différence. C'est pour caster `$eq['id']` en entier int.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : La page se recharge avec F5. Non, PHP a besoion de chargement pour faire une mise à jour de la page. 

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : il y avait 37 lignes en commun. 'include' sert à inclure une page qui n'est pas spécialement requis ou primordial comme les header, 'require' c'est plutot les pages necessaires comme les pages de fonctions primordiales au fonctionnement ded la page. 

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, il ya également besoin de l'echappement pour séparer les codes et les données. Je dirais qu'ils sont plus complémentaires que interchangeables

---

## 3\. Tests du formulaire (partie 3\)

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide | Affichage de la liste d'erreurs | oui |
| E-mail invalide | Rejet au niveau PHP par filter_var | oui |
| Retour antérieur à la sortie | Rejet par $form['date_retour_prevue'] <= $form['date_sortie'] avec message d'erreur | oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | on exécute la transaction | oui |
| Actualisation (F5) après enregistrement | il y a recharge detail.php et ne renvoie pas le POST. | oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | l'équipement ne s'affiche pas comme option + un autre check avant la transaction | oui |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :   $sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $recherche . "%' ORDER BY reference";
    
- **Recherche normale** (valeur saisie et résultat) :  résulat normal
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :  je recois une erreur pdo: General error
- **Correction appliquée** (copiez la ligne de code) : $stmt = $pdo->prepare(
        'SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference'
    );
    $stmt->execute([':q' => '%' . $recherche . '%']); 
- **Résultat après correction** : sans erreur et retourne qu'il y a pas de equipement orrespondant

### Expérience B : faille XSS

- **Ligne de code sans échappement** :  <?= $pret['emprunteur'] ?> · <?= e($pret['date_sortie']) ?>
                                    
- **Valeur enregistrée** :  <script>alert('XSS')</script>
- **Comportement observé dans la page** :  on observe une erreur XXS , le script est executé, il affiche l'alerte.
- **Explication** : il prend la valeur enregistrée pour un xss stocké en erreur, le navigateur ne distingue pas la valeur et les vraies balises enregistrées 
- **Correction appliquée et résultat** : remise en place de l'échappement

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  partie 1
- **Essai seul avant le prompt** (durée, résultat) :  7min
- **Prompt envoyé** :  explique moi ce que ces bouts signifie: $pdo->setAttribute(PDO::ATTR_ERRMODE, et $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,
- **Réponse retenue** (résumé) :  il s'agit du mode de gestion des erreurs. Il définit comment PDO réagit quand une requête SQL échoue ou qu'un problème de connexion survient.
- **Réponse rejetée ou modifiée**, avec la raison :  
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :  relecture du code
- **Apprentissage** (une phrase, avec vos mots) : apprentissage d'un nouveau element de pdo

### Échange n° 2

- **Partie / niveau** :  partie 2
- **Essai seul avant le prompt** :  10min
- **Prompt envoyé** : fecthAll n'est-il pas une bonne réponses? Pourquoi il y a erreur $nb = $pdo->query('SELECT COUNT(*) FROM equipements')->fecthAll();
echo "Base créée : $nb équipements\n"; 
- **Réponse retenue** :  il s'agissait un faute de frappe et il renvoie un tableau
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** : test dans le navigateur  
- **Apprentissage** : 

### Échange n° 3

- **Partie / niveau** :  partie 3 niveau 2
- **Essai seul avant le prompt** :  
- **Prompt envoyé** :  quelle est la condition pour savoir qu'un champ de mail est valide ou pas?
- **Réponse retenue** : la validation PHP et la validation html
- **Réponse rejetée ou modifiée** :  la validation via DNS
- **Vérification effectuée** :  test dans le navigateur
- **Apprentissage** : Ils existent des validations multi-couches

### Échange n° 4

- **Partie / niveau** :  partie 3 niveau 2
- **Essai seul avant le prompt** :  
- **Prompt envoyé** :  quelles sont les etapes si on veut faire une transaction avec pdo sur php
- **Réponse retenue** :  Démarrer la transaction avec $pdo->beginTransaction(); Préparer et exécuter les requêtes; Valider la transaction avec $pdo->commit(); Annuler en cas d'erreur dans le catch
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  test dans le navigateur
- **Apprentissage** : Les étapes detransactuions pdo + les syntaxe

### Échange n° 5

- **Partie / niveau** : Partie 4 · Niveau 2 
- **Essai seul avant le prompt** :  
- **Prompt envoyé** :  comment retourner dans catch un http 404?
- **Réponse retenue** :  utilisation de 'http_response_code'
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  test dans navigateur 
- **Apprentissage** : les syntaxes de http pour 404

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :--- | :--- | :--- | :--- |
| `PHP Fatal error: Uncaught Error: Undefined constant PDO::FECTH8 in D:\Study\Master1\Harmonisation\seance-02\inc\db.php:8` | Faute de frappe dans le nom de la constante PDO (`FECTH8` n'existe pas). | Remplacer `PDO::FECTH8` par `PDO::FETCH_ASSOC`. | Utiliser l'autocomplétion de l'éditeur, relire les constantes et activer l'analyse statique / linting. |
| `PHP Fatal error: Uncaught Error: Call to undefined method PDOStatement::fecthColumn() in D:\Study\Master1\Harmonisation\seance-02\init.php:11` | Inversion de lettres dans le nom de la méthode (`fecthColumn()` au lieu de `fetchColumn()`). | Remplacer `fecthColumn()` par `fetchColumn()`. | S'appuyer sur l'IDE/LSP et tester les scripts en CLI/navigateur après chaque édition. |
| `Fatal error: Uncaught Error: Call to undefined method PDOStatement::___() in D:\Study\Master1\Harmonisation\seance-02\liste.php:5` | Espace réservé (`___`) non remplacé dans l'appel de méthode sur `PDOStatement`. | Remplacer `___()` par `fetchAll()`. | Faire une recherche globale de `___` (ou `TODO`) avant d'exécuter le code. |
| `Fatal error: Uncaught Error: Call to undefined function ___() in D:\Study\Master1\Harmonisation\seance-02\liste.php:54` | Espace réservé (`___`) non remplacé pour l'appel de fonction d'échappement. | Remplacer `___(` par `e(` et s'assurer que `e()` est définie/incluse. | Vérifier l'absence de trous (`___`) dans les templates et centraliser les helpers en début de script. |
| `Parse error: syntax error, unexpected token "endforeach", expecting "elseif" or "else" or "endif" in D:\Study\Master1\Harmonisation\seance-02\detail.php on line 141` | Bloc `if (...):` à l'intérieur du `foreach` non fermé par `endif;` avant `endforeach;`. | Ajouter `<?php endif; ?>` avant `</li>` / `<?php endforeach; ?>`. | Indenter rigoureusement les blocs alternatifs (`:` / `endif` / `endforeach`) et vérifier l'appairage à chaque ajout. |
---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  D
- **Démarche suivie** :  création d'une requete pour avoir le nombre d'équipements par état à l'aide d'une seule requête avec 'GROUP BY'.
- **Résultat** (captures dans `journal/seance-02/captures/`) :  journal/seance-02/captures/tableaudebord.png
- **Limites constatées** : il faut définir tous les états sinon les etats sans equipements ne sera pas listés. Il faut aussi associer les états à leurs totaux.

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**
GET: pour lister et rechercher, ses valeurs sont visibles aux niveau de l'URL. ex: dans detail.php?id=1, on affiche les details de l'equipement_id = 1.
POST: c'est pour les créations et modifications notemment dans formulaire.php, les données ne sont pas visibles sur les URL.

**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**
Une requete préparée est plus sure car dans la concaténation quand on utilise des caractères spéciaux cela casse l'injection dans la requete.
**3\. Rôle de `htmlspecialchars`, et faille évitée**
htmlspecialchars ou e() dans mon cas, evite les failles de xss; pour séparer les données et le code. Sans elle, les données ressemblant à des codes sont exécutées.
**4\. Pourquoi rediriger après un POST réussi ?**
Pour eviter de recharger la page avec le post et avoir une données doublées.
**5\. Différence entre `include` et `require`**
include est pour les pages non obligatoires ou simplement que l'on peut retirer, comme le header ou footer. Require c'est pour les pages sans qui la page actuelle ne fonctionne pas; disons la pages avec les fonctions de la page nous optons pour require.
**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**
La non séparation du code de l'affichage et des fichiers de fonctions php.
Manque de factorisation du code.
---

## 9\. Bilan

- **Une notion maintenant claire** :  La notion XSS et des rappels de requetes PHP
- **Une notion encore floue** : Les différences des fonctions 'fetch' dans PHP 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) index.php: $counts = array_column($rows, 'total', 'etat'); je comprends le code mais non le pourquoi
  
- **Part du travail assistée par l'IA** (estimation en %) :  20%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) : 1\. 2\. 3\.  
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☑ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☑ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☑ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☑ |
| Échappement et failles XSS | ☐ | ☐ | ☑ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base sans erreur  
- [X] Numéro ETU renseigné en tête de journal  
- [X] Journal placé dans `journal/seance-02/` du dépôt public  
- [X] Captures dans `journal/seance-02/captures/`  
- [] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [] Tag `seance-02` créé et poussé