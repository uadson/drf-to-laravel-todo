<?php

declare(strict_types=1);

use App\Infrastructure\Database\ConnectionFactory;
use DI\ContainerBuilder;
use Psr\Container\ContainerInterface;
use Slim\Views\Twig;

/**
 * Configura o container PSR-11 (PHP-DI) da aplicação Slim 4.
 *
 * Equivalente pedagógico: Service Container do Laravel (porém explícito).
 */
return static function (): ContainerInterface {
    $builder = new ContainerBuilder();
    $settingsFactory = require __DIR__ . '/settings.php';

    $builder->addDefinitions([
        'settings' => $settingsFactory,
        \PDO::class => static function (ContainerInterface $container): \PDO {
            /** @var array{db: array{host: string, port: int, database: string, username: string, password: string}} $settings */
            $settings = $container->get('settings');
            return ConnectionFactory::create($settings['db']);
        },
        Twig::class => static function (): Twig {
            return Twig::create(__DIR__ . '/../templates', [
                'cache' => false,
                'auto_reload' => true,
            ]);
        },
    ]);

    return $builder->build();
};
