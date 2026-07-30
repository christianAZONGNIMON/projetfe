<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// 1. Vérification du mode maintenance
if (file_exists($maintenance = __DIR__.'/../laravel_core/storage/framework/maintenance.php')) {
    require $maintenance;
}

// 2. Enregistrement de l'autoloader Composer
require __DIR__.'/../laravel_core/vendor/autoload.php';

// 3. Démarrage de l'application Laravel
$app = require_once __DIR__.'/../laravel_core/bootstrap/app.php';

// 4. Traitement de la requête HTTP
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);