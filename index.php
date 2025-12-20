<?php

// 2.1 : Import du fichier Psr4AutoloaderClass.php
require_once __DIR__ . '/helpers/Psr4AutoloaderClass.php';

// 2.2 : Création d'une instance de l'autoloader et enregistrement
$loader = new Helpers\Psr4AutoloaderClass();
$loader->register();

// 2.3 : Enregistrement du namespace Helpers
$loader->addNamespace('Helpers', __DIR__ . '/helpers');

// Ici tu pourras ajouter d'autres namespaces pour ton application MVC
// Exemple pour les futurs namespaces :
// $loader->addNamespace('Controllers', __DIR__ . '/controllers');
// $loader->addNamespace('Models', __DIR__ . '/models');
// $loader->addNamespace('Views', __DIR__ . '/views');

// Le reste de ton code viendra ici
echo "Autoloader PSR-4 configuré avec succès !";

?>