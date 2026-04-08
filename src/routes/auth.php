<?php
declare(strict_types=1);

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Delight\Auth\Auth;
use Delight\Auth\InvalidEmailException;
use Delight\Auth\InvalidPasswordException;
use Delight\Auth\UserAlreadyExistsException;
use Delight\Auth\TooManyRequestsException;
use Delight\Auth\AttemptCancelledException;

$app->get('/login', function (Request $request, Response $response, array $args) {
    $auth = $this->get(Auth::class);
    
    // If already logged in, redirect to dashboard
    if ($auth->isLoggedIn()) {
        return $response
            ->withHeader('Location', '/dashboard')
            ->withStatus(302);
    }
    
    $renderer = $this->get('renderer');
    $renderer('login.php', [
        'title' => 'Login - Animal Care',
        'isLoggedIn' => false,
        'page' => 'login'
    ]);
    
    return $response;
})->setName('login');

$app->post('/login', function (Request $request, Response $response, array $args) {
    $auth = $this->get(Auth::class);
    $data = $request->getParsedBody();
    
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    $remember = isset($data['remember']) ? (int)$data['remember'] : 0;
    
    try {
        $auth->login($email, $password, $remember * 60 * 60 * 24 * 365); // 1 year if remember me checked
        
        // Redirect to dashboard on successful login
        return $response
            ->withHeader('Location', '/dashboard')
            ->withStatus(302);
    } catch (InvalidEmailException $e) {
        $error = 'Wrong email address or password';
    } catch (InvalidPasswordException $e) {
        $error = 'Wrong email address or password';
    } catch (AttemptCancelledException $e) {
        $error = 'Login attempt cancelled';
    } catch (TooManyRequestsException $e) {
        $error = 'Too many login attempts. Please try again later.';
    }
    
    $renderer = $this->get('renderer');
    $renderer('login.php', [
        'title' => 'Login - Animal Care',
        'isLoggedIn' => false,
        'error' => $error ?? 'Login failed',
        'page' => 'login'
    ]);
    
    return $response;
});

$app->get('/register', function (Request $request, Response $response, array $args) {
    $auth = $this->get(Auth::class);
    
    // If already logged in, redirect to dashboard
    if ($auth->isLoggedIn()) {
        return $response
            ->withHeader('Location', '/dashboard')
            ->withStatus(302);
    }
    
    $renderer = $this->get('renderer');
    $renderer('register.php', [
        'title' => 'Register - Animal Care',
        'isLoggedIn' => false,
        'page' => 'register'
    ]);
    
    return $response;
})->setName('register');

$app->post('/register', function (Request $request, Response $response, array $args) {
    $auth = $this->get(Auth::class);
    $data = $request->getParsedBody();
    
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    $confirmPassword = $data['confirm_password'] ?? '';
    
    // Validate passwords match
    if ($password !== $confirmPassword) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long';
    } else {
        try {
            $userId = $auth->register($email, $password);
            
            // Auto-login after registration
            $auth->login($email, $password);
            
            // Redirect to dashboard
            return $response
                ->withHeader('Location', '/dashboard')
                ->withStatus(302);
        } catch (InvalidEmailException $e) {
            $error = 'Invalid email address';
        } catch (InvalidPasswordException $e) {
            $error = 'Invalid password';
        } catch (UserAlreadyExistsException $e) {
            $error = 'User already exists';
        } catch (TooManyRequestsException $e) {
            $error = 'Too many registration attempts. Please try again later.';
        }
    }
    
    $renderer = $this->get('renderer');
    $renderer('register.php', [
        'title' => 'Register - Animal Care',
        'isLoggedIn' => false,
        'error' => $error ?? 'Registration failed',
        'page' => 'register'
    ]);
    
    return $response;
});

$app->get('/logout', function (Request $request, Response $response, array $args) {
    $auth = $this->get(Auth::class);
    
    if ($auth->isLoggedIn()) {
        $auth->logOut();
        $auth->destroySession();
    }
    
    return $response
        ->withHeader('Location', '/')
        ->withStatus(302);
})->setName('logout');

$app->get('/dashboard', function (Request $request, Response $response, array $args) {
    $auth = $this->get(Auth::class);
    
    // If not logged in, redirect to login
    if (!$auth->isLoggedIn()) {
        return $response
            ->withHeader('Location', '/login')
            ->withStatus(302);
    }
    
    $userId = $auth->getUserId();
    $email = $auth->getEmail();
    $username = $auth->getUsername();
    
    $renderer = $this->get('renderer');
    $renderer('dashboard.php', [
        'title' => 'Dashboard - Animal Care',
        'isLoggedIn' => true,
        'userId' => $userId,
        'email' => $email,
        'username' => $username,
        'page' => 'dashboard'
    ]);
    
    return $response;
})->setName('dashboard');