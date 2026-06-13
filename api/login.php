<?php

session_start();
header("Content-Type: application/json");

// required file paths
require __DIR__ . "/../connection/db.php";
require __DIR__ . "/../includes/autoloader.inc.php";

$pdo = (new Connection())->getConnection();

$controller = new LoginController($pdo);
$controller->handle();