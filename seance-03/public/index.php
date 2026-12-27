<?php

require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/router.php';
require_once __DIR__ . '/../src/actions.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$routes = require __DIR__ . '/../src/routes.php';
$methode = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$chemin = chemin_courant();

repartir($methode, $chemin, $routes);