<?php

declare(strict_types=1);

use App\Application\AppFactory;
use Dotenv\Dotenv;

require __DIR__ . '/../vendor/autoload.php';

$rootPath = dirname(__DIR__);
if (is_file($rootPath . '/.env')) {
    Dotenv::createImmutable($rootPath)->safeLoad();
}

$app = AppFactory::create();
date_default_timezone_set((string) ($app->getContainer()?->get('settings')['app']['timezone'] ?? 'UTC'));

$app->run();
