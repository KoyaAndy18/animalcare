<?php
declare(strict_types=1);

use Delight\Auth\Auth;
use Delight\Db\PdoDsn;

return [
    // MySQL database configuration
    'db.dsn' => 'mysql:host=localhost;dbname=animalcare;charset=utf8mb4',
    'db.username' => 'root',
    'db.password' => '',
    
    // Auth service
    Auth::class => function ($container) {
        $dsn = $container->get('db.dsn');
        $username = $container->get('db.username');
        $password = $container->get('db.password');
        $dbConnection = new PdoDsn($dsn, $username, $password);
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
