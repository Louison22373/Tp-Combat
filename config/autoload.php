
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

function chargerClasse($classname)
{
    require_once __DIR__ . '/../classes/' . $classname . '.php';
}

spl_autoload_register('chargerClasse');

session_start();
