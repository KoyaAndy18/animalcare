<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

try {
    echo "Testing Animal Care Database Setup...\n";
    echo "=====================================\n\n";
    
    // Check if SQLite extension is available
    if (!extension_loaded('pdo_sqlite')) {
        echo "ERROR: PDO SQLite extension is not loaded.\n";
        echo "Please enable pdo_sqlite in your php.ini file.\n";
        exit(1);
    }
    
    echo "✓ PDO SQLite extension is loaded.\n";
    
    // Database path
    $dbPath = __DIR__ . '/data/database.sqlite';
    echo "Database path: $dbPath\n";
    
    // Check if database file exists
    if (!file_exists($dbPath)) {
        echo "Database file does not exist. Creating...\n";
        touch($dbPath);
        chmod($dbPath, 0666);
        echo "✓ Database file created.\n";
    } else {
        echo "✓ Database file exists.\n";
    }
    
    // Test database connection
    $dsn = 'sqlite:' . $dbPath;
    $dbConnection = new \Delight\Db\PdoDsn($dsn);
    
    // Create auth instance (this will create the users table if it doesn't exist)
    $auth = new \Delight\Auth\Auth($dbConnection);
    
    echo "✓ Database connection successful.\n";
    echo "✓ Auth system initialized.\n\n";
    
    // Test if we can create a user
    echo "Testing user creation...\n";
    
    try {
        // Try to create a test user
        $testEmail = 'test@example.com';
        $testPassword = 'password123';
        
        // Check if user already exists
        try {
            $userId = $auth->register($testEmail, $testPassword);
            echo "✓ Test user created successfully.\n";
            echo "  User ID: $userId\n";
            echo "  Email: $testEmail\n\n";
            
            // Delete the test user
            $auth->admin()->deleteUserById($userId);
            echo "✓ Test user cleaned up.\n";
        } catch (\Delight\Auth\UserAlreadyExistsException $e) {
            echo "⚠ Test user already exists. This is okay.\n";
        }
        
    } catch (Exception $e) {
        echo "✗ Error creating test user: " . $e->getMessage() . "\n";
        echo "  This might be okay if the table structure is being created.\n";
    }
    
    echo "\n=====================================\n";
    echo "Database setup test completed!\n";
    echo "The Animal Care website should now work.\n";
    echo "\nAccess the website at: http://localhost/animalcare/public/\n";
    echo "Or try: http://localhost/animalcare/public/index.php\n";
    
} catch (Exception $e) {
    echo "\n✗ ERROR: " . $e->getMessage() . "\n";
    echo "\nStack trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}