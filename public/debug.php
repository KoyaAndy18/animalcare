<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

echo "<h1>Animal Care Debug Page</h1>";
echo "<h3>Testing Route Registration and Database</h3>";
echo "<hr>";

// Test 1: Basic PHP
echo "<h4>Test 1: PHP Environment</h4>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Working Directory: " . __DIR__ . "<br>";
echo "Request URI: " . ($_SERVER['REQUEST_URI'] ?? 'N/A') . "<br>";

// Test 2: Check if vendor autoload works
echo "<h4>Test 2: Composer Autoload</h4>";
if (class_exists('DI\Container')) {
    echo "✓ DI\\Container class exists<br>";
} else {
    echo "✗ DI\\Container class NOT found<br>";
}

if (class_exists('Slim\Factory\AppFactory')) {
    echo "✓ Slim\\Factory\\AppFactory class exists<br>";
} else {
    echo "✗ Slim\\Factory\\AppFactory class NOT found<br>";
}

if (class_exists('Delight\Auth\Auth')) {
    echo "✓ Delight\\Auth\\Auth class exists<br>";
} else {
    echo "✗ Delight\\Auth\\Auth class NOT found<br>";
}

// Test 3: Try to create Slim app
echo "<h4>Test 3: Slim Application</h4>";
try {
    $app = \Slim\Factory\AppFactory::create();
    echo "✓ Slim app created successfully<br>";
    
    // Add a test route
    $app->get('/debug-test', function ($request, $response, $args) {
        $response->getBody()->write("Debug test route works!");
        return $response;
    });
    
    echo "✓ Test route registered<br>";
    
    // Check if our route files exist
    echo "<h4>Test 4: Route Files</h4>";
    $routeFiles = [
        'home.php' => __DIR__ . '/../src/routes/home.php',
        'auth.php' => __DIR__ . '/../src/routes/auth.php',
        'about.php' => __DIR__ . '/../src/routes/about.php',
    ];
    
    foreach ($routeFiles as $name => $path) {
        if (file_exists($path)) {
            echo "✓ $name exists<br>";
        } else {
            echo "✗ $name NOT found at: $path<br>";
        }
    }
    
    // Test 5: Database connection
    echo "<h4>Test 5: Database Connection</h4>";
    $dbPath = __DIR__ . '/../data/database.sqlite';
    echo "Database path: $dbPath<br>";
    
    if (file_exists($dbPath)) {
        echo "✓ Database file exists<br>";
        if (is_writable($dbPath)) {
            echo "✓ Database file is writable<br>";
        } else {
            echo "✗ Database file is NOT writable<br>";
        }
    } else {
        echo "✗ Database file does NOT exist<br>";
        echo "Attempting to create...<br>";
        if (touch($dbPath)) {
            echo "✓ Database file created<br>";
        } else {
            echo "✗ Failed to create database file<br>";
        }
    }
    
    // Test 6: Try to connect to database
    try {
        $dsn = 'sqlite:' . $dbPath;
        $dbConnection = new \Delight\Db\PdoDsn($dsn);
        echo "✓ Database connection successful<br>";
        
        // Try to create auth instance
        $auth = new \Delight\Auth\Auth($dbConnection);
        echo "✓ Auth system initialized<br>";
    } catch (Exception $e) {
        echo "✗ Database/Auth error: " . $e->getMessage() . "<br>";
    }
    
} catch (Exception $e) {
    echo "✗ Error creating Slim app: " . $e->getMessage() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

echo "<hr>";
echo "<h4>Next Steps:</h4>";
echo "1. If all tests pass, the issue is likely with .htaccess/mod_rewrite<br>";
echo "2. Try accessing: <a href='/animalcare/public/debug-test'>/animalcare/public/debug-test</a><br>";
echo "3. If that gives 404, mod_rewrite is NOT working<br>";
echo "4. If you see 'Debug test route works!', routing IS working<br>";

echo "<h4>Common Solutions:</h4>";
echo "1. Enable mod_rewrite in Apache: <code>a2enmod rewrite</code> (Linux) or uncomment in httpd.conf (Windows)<br>";
echo "2. Allow .htaccess overrides in Apache config: <code>AllowOverride All</code><br>";
echo "3. Try accessing via: <code>http://localhost/animalcare/public/index.php/</code><br>";

?>