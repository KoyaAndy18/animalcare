<?php
declare(strict_types=1);

namespace AnimalCare\Middleware;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Delight\Auth\Auth;

class AuthMiddleware
{
    private $auth;
    
    public function __construct(Auth $auth)
    {
        $this->auth = $auth;
    }
    
    public function __invoke(Request $request, RequestHandler $handler): Response
    {
        // Check if user is authenticated
        if (!$this->auth->isLoggedIn()) {
            // Redirect to login page
            $response = new \Slim\Psr7\Response();
            return $response
                ->withHeader('Location', '/login')
                ->withStatus(302);
        }
        
        // User is authenticated, continue
        return $handler->handle($request);
    }
}