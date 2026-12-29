<?php

define('RACINE', dirname(__DIR__));
$dbOverride = $_ENV['DB_FILE'] ?? getenv('DB_FILE');
define('DB_FILE', (is_string($dbOverride) && $dbOverride !== '')
    ? $dbOverride
    : RACINE . '/data/app.sqlite'
); 
define('NOM_APPLICATION', 'Gestion Équipements');