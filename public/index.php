<?php

// Turn on error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../application/bootstrap.php';

$router = new Stonework_Mvc_Router();
$router->route(new Stonework_Http_Request());