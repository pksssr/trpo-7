<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/Core/view.php';
require_once __DIR__ . '/../src/Core/Router.php';
require_once __DIR__ . '/../src/Controller/HomeController.php';
require_once __DIR__ . '/../src/Controller/CatalogController.php';
require_once __DIR__ . '/../src/Controller/ErrorController.php';

$pages = json_decode((string) file_get_contents(__DIR__ . '/../data/pages.json'), true, flags: JSON_THROW_ON_ERROR);
$routes = [];
$handle = fopen(__DIR__ . '/../data/routes.csv', 'rb');
$headers = fgetcsv($handle, 0, ';');
$headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $headers[0]);
while (($row = fgetcsv($handle, 0, ';')) !== false) {
    if (count($row) === count($headers)) { $routes[] = array_combine($headers, $row); }
}
fclose($handle);
$controllers = [
    'HomeController' => new HomeController($pages),
    'CatalogController' => new CatalogController(),
    'ErrorController' => new ErrorController(),
];
$router = new Router($routes, $controllers);
$path = rtrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/') ?: '/';
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $path);
