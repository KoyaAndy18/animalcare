<?php
declare(strict_types=1);

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

$app->get('/about', function (Request $request, Response $response, array $args) {
    $auth = $this->get(\Delight\Auth\Auth::class);
    $isLoggedIn = $auth->isLoggedIn();
    
    $renderer = $this->get('renderer');
    $renderer('about.php', [
        'title' => 'About Us - Animal Care',
        'isLoggedIn' => $isLoggedIn,
        'page' => 'about'
    ]);
    
    return $response;
})->setName('about');

$app->get('/contact', function (Request $request, Response $response, array $args) {
    $auth = $this->get(\Delight\Auth\Auth::class);
    $isLoggedIn = $auth->isLoggedIn();
    
    $renderer = $this->get('renderer');
    $renderer('about.php', [
        'title' => 'Contact Us - Animal Care',
        'isLoggedIn' => $isLoggedIn,
        'page' => 'contact'
    ]);
    
    return $response;
})->setName('contact');