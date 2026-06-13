<?php
session_start();
header("Content-Type: application/json");
require __DIR__ . "/../includes/autoloader.inc.php";

$controller = new AccessController();
$controller->handle();