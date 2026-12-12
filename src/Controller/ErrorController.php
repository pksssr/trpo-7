<?php
declare(strict_types=1);
final class ErrorController
{
    public function notFound(): void { http_response_code(404); render('404', ['path' => (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH)]); }
}
