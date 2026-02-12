<?php

use App\Controller\HomeController;
use IIA\Autoloader;
use IIA\Framework\Router\Router;

require_once "vendor/IIA/Autoloader.php";

Autoloader::addPath("App", __DIR__ . "/src");
Autoloader::register();

$router = new Router();

$router->get("/", HomeController::class, "index");
$router->get("/about", HomeController::class, "about");

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$httpMethod = $_SERVER['REQUEST_METHOD'];

$router->dispatch($uri, $httpMethod);
