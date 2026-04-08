<?php
declare(strict_types=1);

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Routing\RouteCollectorProxy;

$app->get('/', function (Request $request, Response $response, array $args) {
    $auth = $this->get(\Delight\Auth\Auth::class);
    $isLoggedIn = $auth->isLoggedIn();
    $userId = $isLoggedIn ? $auth->getUserId() : null;
    $email = $isLoggedIn ? $auth->getEmail() : null;
    
    // Render home page
    $renderer = $this->get('renderer');
    $renderer('home.php', [
        'title' => 'Animal Care - Home',
        'isLoggedIn' => $isLoggedIn,
        'userId' => $userId,
        'email' => $email,
        'page' => 'home'
    ]);
    
    return $response;
})->setName('home');

$app->get('/products', function (Request $request, Response $response, array $args) {
    // Sample product data
    $products = [
        [
            'name' => 'Premium Dog Food',
            'description' => 'High-quality nutrition for your furry friend',
            'price' => '$29.99',
            'image' => 'https://images.unsplash.com/photo-1589924691995-400dc9ecc119?w=300&h=200&fit=crop'
        ],
        [
            'name' => 'Cat Toys Set',
            'description' => 'Interactive toys to keep your cat entertained',
            'price' => '$19.99',
            'image' => 'https://images.unsplash.com/photo-1592194996308-7b43878e84a6?w=300&h=200&fit=crop'
        ],
        [
            'name' => 'Pet Grooming Kit',
            'description' => 'Complete grooming tools for all pet types',
            'price' => '$34.99',
            'image' => 'https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?w=300&h=200&fit=crop'
        ],
        [
            'name' => 'Bird Cage',
            'description' => 'Spacious and comfortable bird habitat',
            'price' => '$49.99',
            'image' => 'https://images.unsplash.com/photo-1552728089-57bdde30beb3?w=300&h=200&fit=crop'
        ],
        [
            'name' => 'Fish Tank Starter',
            'description' => 'Complete aquarium setup for beginners',
            'price' => '$79.99',
            'image' => 'https://images.unsplash.com/photo-1502920514313-52581002a659?w=300&h=200&fit=crop'
        ],
        [
            'name' => 'Pet First Aid Kit',
            'description' => 'Essential medical supplies for pet emergencies',
            'price' => '$24.99',
            'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300&h=200&fit=crop'
        ],
    ];
    
    $auth = $this->get(\Delight\Auth\Auth::class);
    $isLoggedIn = $auth->isLoggedIn();
    
    $renderer = $this->get('renderer');
    $renderer('home.php', [
        'title' => 'Animal Care Products',
        'isLoggedIn' => $isLoggedIn,
        'products' => $products,
        'page' => 'products'
    ]);
    
    return $response;
})->setName('products');