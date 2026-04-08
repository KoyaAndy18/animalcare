<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

echo "<h1>MySQL Database Connection Test</h1>";
echo "<h3>Testing connection to MySQL database 'animalcare'</h3>";
echo "<hr>";

try {
    // Test 1: Check if MySQL PDO extension is loaded
    echo "<h4>Test 1: PHP Extensions</h4>";
    if (!extension_loaded('pdo_mysql')) {
        echo "<p style='color: red;'>✗ PDO MySQL extension is NOT loaded</p>";
        echo "<p>Please enable extension=pdo_mysql in your php.ini file</p>";
    } else {
        echo "<p style='color: green;'>✓ PDO MySQL extension is loaded</p>";
    }
    
    // Test 2: Try to connect to MySQL
    echo "<h4>Test 2: MySQL Connection</h4>";
    
    $dsn = 'mysql:host=localhost;dbname=animalcare;charset=utf8mb4';
    $username = 'root';
    $password = '';
    
    echo "DSN: $dsn<br>";
    echo "Username: $username<br>";
    echo "Password: (empty)<br>";
    
    try {
        // First try to connect without selecting database (to check if database exists)
        $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<p style='color: green;'>✓ Connected to MySQL server</p>";
        
        // Check if database exists
        $stmt = $pdo->query("SHOW DATABASES LIKE 'animalcare'");
        $databaseExists = $stmt->fetch();
        
        if ($databaseExists) {
            echo "<p style='color: green;'>✓ Database 'animalcare' exists</p>";
            
            // Now connect to the specific database
            $pdo = new PDO($dsn, $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo "<p style='color: green;'>✓ Connected to database 'animalcare'</p>";
            
            // Test 3: Test with PHP-Auth PdoDsn
            echo "<h4>Test 3: PHP-Auth Connection</h4>";
            try {
                $dbConnection = new \Delight\Db\PdoDsn($dsn, $username, $password);
                echo "<p style='color: green;'>✓ PHP-Auth PdoDsn connection successful</p>";
                
                // Test 4: Create Auth instance
                $auth = new \Delight\Auth\Auth($dbConnection);
                echo "<p style='color: green;'>✓ Auth system initialized with MySQL</p>";
                
                // Test 5: Check tables
                echo "<h4>Test 4: Database Tables</h4>";
                $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
                
                if (empty($tables)) {
                    echo "<p style='color: orange;'>⚠ No tables found in database</p>";
                    echo "<p>This is normal - tables will be created automatically when you first register a user.</p>";
                } else {
                    echo "<p style='color: green;'>✓ Found " . count($tables) . " table(s):</p>";
                    echo "<ul>";
                    foreach ($tables as $table) {
                        echo "<li>$table</li>";
                    }
                    echo "</ul>";
                }
                
            } catch (Exception $e) {
                echo "<p style='color: red;'>✗ PHP-Auth error: " . $e->getMessage() . "</p>";
            }
            
        } else {
            echo "<p style='color: orange;'>⚠ Database 'animalcare' does NOT exist</p>";
            echo "<p>Creating database 'animalcare'...</p>";
            
            try {
                $pdo->exec("CREATE DATABASE IF NOT EXISTS animalcare CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                echo "<p style='color: green;'>✓ Database 'animalcare' created successfully</p>";
                
                // Now connect to the new database
                $pdo = new PDO($dsn, $username, $password);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                echo "<p style='color: green;'>✓ Connected to newly created database</p>";
                
            } catch (Exception $e) {
                echo "<p style='color: red;'>✗ Failed to create database: " . $e->getMessage() . "</p>";
            }
        }
        
    } catch (PDOException $e) {
        echo "<p style='color: red;'>✗ MySQL Connection Error: " . $e->getMessage() . "</p>";
        echo "<p>Common solutions:</p>";
        echo "<ul>";
        echo "<li>Make sure MySQL is running in XAMPP</li>";
        echo "<li>Check if MySQL service is started</li>";
        echo "<li>Verify username/password in XAMPP phpMyAdmin</li>";
        echo "<li>Check if MySQL port (3306) is not blocked</li>";
        echo "</ul>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ General Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h4>Next Steps:</h4>";
echo "<ol>";
echo "<li>If all tests pass, your MySQL configuration is correct</li>";
echo "<li>Try accessing the website: <a href='/animalcare/public/'>Animal Care Website</a></li>";
echo "<li>Register a user - this will create the necessary tables automatically</li>";
echo "</ol>";

echo "<h4>MySQL Status Check:</h4>";
echo "<p>Check if MySQL is running in XAMPP Control Panel:</p>";
echo "<ul>";
echo "<li>Open XAMPP Control Panel</li>";
echo "<li>Look for MySQL module</li>";
echo "<li>Click 'Start' if it's not running</li>";
echo "<li>Default MySQL port: 3306</li>";
echo "</ul>";

?>