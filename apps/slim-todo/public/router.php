<?php

declare(strict_types=1);

// Router para o servidor embutido do PHP (`php -S`): serve arquivos estáticos existentes
// ou delega todas as demais rotas ao front controller `public/index.php`.
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$publicFile = __DIR__ . $uri;

if ($uri !== '/' && is_file($publicFile)) {
    return false;
}

require __DIR__ . '/index.php';
