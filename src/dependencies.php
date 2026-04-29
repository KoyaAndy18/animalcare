<?php
declare(strict_types=1);

use Delight\Auth\Auth;
use Delight\Db\PdoDsn;

return [
    // SQLite database configuration (from .env)
    'db.driver' => $_ENV['DB_DRIVER'] ?? 'sqlite',
    'db.path' => __DIR__ . '/../' . ($_ENV['DB_PATH'] ?? 'data/database.sqlite'),
    
    // Auth service
    Auth::class => function ($container) {
        $driver = $container->get('db.driver');
        $path = $container->get('db.path');
        $dsn = $driver . ':' . $path;
        $dbConnection = new PdoDsn($dsn);
        return new Auth($dbConnection);
    },
    
    // Template renderer
    'renderer' => function ($container) {
        return function ($template, $data = []) {
            extract($data);
            require __DIR__ . '/../templates/layout.php';
        };
    }
];
