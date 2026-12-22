# Préparation de la séance 2 : installation de PHP


| | |
|---|---|
| **Numéro ETU** | 3215 |
| **Système** (Windows, macOS, Linux et version) | windows |
| **Méthode d'installation** | Archive officielle de PHP  |
| **Durée de l'installation** | 35min |


## Résultats des tests


**Test 1, `php -v` :**

PHP 8.6.1 (cli) (built: Dec 15 2026 21:34:17) (NTS Visual C++ 2026 x64)
Copyright © The PHP Group and Contributors
Built by The PHP Group
Zend Engine v4.6.1, Copyright © Zend by Perforce
    with Zend OPcache v8.6.1, Copyright ©, by Zend by Perforce



**Test 2, extensions :**

php -m | Select-String -Pattern "pdo_sqlite|sqlite3|mbstring"

mbstring
pdo_sqlite
sqlite3


**Test 3, `php test.php` :**
PHP 8.6.1 fonctionne                                                                                                    
SQLite OK : Aina                                 


**Test 4, serveur intégré** (fonctionne : oui ou non) : OUI 
[Tue Dec 22 18:09:33 2026] PHP 8.6.1 Development Server (http://localhost:8000) started                                 [Tue Dec 22 18:09:46 2026] [::1]:65093 Accepted                                                                         [Tue Dec 22 18:09:46 2026] [::1]:65093 [200]: GET /                                                                     [Tue Dec 22 18:09:46 2026] [::1]:65093 Closing                                                                          [Tue Dec 22 18:09:46 2026] [::1]:65094 Accepted                                                                         [Tue Dec 22 18:09:46 2026] [::1]:65094 [200]: GET /favicon.ico                                                          [Tue Dec 22 18:09:46 2026] [::1]:65094 Closing  


## Difficultés rencontrées


| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
|PHP Warning:  'C:\Windows\SYSTEM32\VCRUNTIME140.dll' 14.42 is not compatible with this PHP build linked with 14.52 in Unknown on line 0  | LE VCRuntime n'est pas compatible avec le php installée | mis à jour du vsRuntime|


## Usage de l'IA (si utilisée)


**Prompt envoyé:** php -v: "PHP Warning:  'C:\Windows\SYSTEM32\VCRUNTIME140.dll' 14.42 is not compatible with this PHP build linked with 14.52 in Unknown on line 0", comment savoitr la version de vcruntime? Comment changer la version?
**réponse retenue:**Mettre à jour le runtime VC++ (recommandé pour garder PHP 8.6)
Téléchargez le redistributable officiel le plus récent via le lien Microsoft
**vérification effectuée:** relancement de php -v aprèès la mise à jour
