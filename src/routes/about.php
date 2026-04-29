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

$app->post('/contact', function (Request $request, Response $response, array $args) {
    $data = $request->getParsedBody();
    
    $name = $data['name'] ?? '';
    $email = $data['email'] ?? '';
    $subject = $data['subject'] ?? '';
    $message = $data['message'] ?? '';
    $petType = $data['pet_type'] ?? '';
    
    // Here you would typically send an email or save to database
    // For now, we'll just redirect with a success message
    
    $auth = $this->get(\Delight\Auth\Auth::class);
    $isLoggedIn = $auth->isLoggedIn();
    
    $renderer = $this->get('renderer');
    $renderer('about.php', [
        'title' => 'Contact Us - Animal Care',
        'isLoggedIn' => $isLoggedIn,
        'page' => 'contact',
        'success' => 'Thank you for your message! We will get back to you soon.'
    ]);
    
    return $response;
});
