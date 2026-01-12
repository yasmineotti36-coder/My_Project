<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/Helpers/Psr4AutoloaderClass.php';

$loader = new Helpers\Psr4AutoloaderClass();
$loader->register();

// Enregistrement des namespaces
$loader->addNamespace('Helpers', __DIR__ . '/Helpers');
$loader->addNamespace('Controllers', __DIR__ . '/Controllers');
$loader->addNamespace('Config', __DIR__ . '/Config');
$loader->addNamespace('Models', __DIR__ . '/Models');
$loader->addNamespace('League\\Plates', __DIR__ . '/Vendor/Plates/src');
$loader->addNamespace('Service', __DIR__ . '/Service');
$loader->addNamespace('Exceptions', __DIR__ . '/Exceptions');

use Controllers\Router\Router;

$router = new Router('action');
$router->routing($_GET, $_POST);