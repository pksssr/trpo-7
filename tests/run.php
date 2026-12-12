<?php
declare(strict_types=1);
$path = __DIR__ . '/../data/routes.csv';
$handle = fopen($path, 'rb');
$headers = fgetcsv($handle, 0, ';'); $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $headers[0]);
$routes=[]; while (($row=fgetcsv($handle,0,';'))!==false) { if(count($row)===count($headers)) $routes[]=array_combine($headers,$row); } fclose($handle);
$required=['/','/catalog','/about','/missing'];
foreach($required as $route) { if(!in_array($route,array_column($routes,'path'),true)) throw new RuntimeException("Нет маршрута $route"); echo "[OK] $route\n"; }
$pages=json_decode((string)file_get_contents(__DIR__.'/../data/pages.json'),true,flags:JSON_THROW_ON_ERROR);
if(empty($pages['store_name']) || count($pages['benefits'])<1) throw new RuntimeException('pages.json не содержит обязательные поля.');
echo "[OK] pages.json и маршруты загружены\n";
$notFound = file_get_contents(__DIR__ . '/../src/Controller/ErrorController.php');
if (!str_contains($notFound, 'http_response_code(404)')) throw new RuntimeException('Маршрут /missing должен отдавать HTTP 404.');
echo "[OK] /missing использует статус 404\n";
