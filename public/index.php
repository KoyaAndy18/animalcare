<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

// Start session
session_start();

// Create DI container
$containerBuilder = new DI\ContainerBuilder();
$containerBuilder->addDefinitions(__DIR__ . '/../src/dependencies.php');
$container = $containerBuilder->build();

// Create Slim app
$app = \Slim\Factory\AppFactory::createFromContainer($container);

// Add error middleware with detailed error display
$errorMiddleware = $app->addErrorMiddleware(true, true, true);

// Add a simple test route FIRST for debugging
$app->get('/test-route', function ($request, $response, $args) {
    $response->getBody()->write("Test route works! Slim routing is functional.");
    return $response;
});

// Register routes
require __DIR__ . '/../src/routes/home.php';
require __DIR__ . '/../src/routes/auth.php';
require __DIR__ . '/../src/routes/about.php';

// Run application
$app->run();
