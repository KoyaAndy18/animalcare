<?php
echo "<h1>Fix .htaccess Configuration</h1>";

// Check current .htaccess
$htaccessPath = __DIR__ . '/.htaccess';
if (file_exists($htaccessPath)) {
    $htaccessContent = file_get_contents($htaccessPath);
    echo "<h3>Current .htaccess:</h3>";
    echo "<pre>" . htmlspecialchars($htaccessContent) . "</pre>";
    
    // Check if we need to modify it
    if (strpos($htaccessContent, 'RewriteBase') === false) {
        echo "<h3 style='color: orange;'>Adding RewriteBase directive...</h3>";
        
        $newHtaccess = "RewriteEngine On\n";
        $newHtaccess .= "RewriteBase /animalcare/public/\n\n";
        $newHtaccess .= "# Redirect all requests to index.php unless the file exists\n";
        $newHtaccess .= "RewriteCond %{REQUEST_FILENAME} !-f\n";
        $newHtaccess .= "RewriteCond %{REQUEST_FILENAME} !-d\n";
        $newHtaccess .= "RewriteRule ^ index.php [QSA,L]\n\n";
        $newHtaccess .= "# Security headers\n";
        $newHtaccess .= "Header set X-Content-Type-Options \"nosniff\"\n";
        $newHtaccess .= "Header set X-Frame-Options \"SAMEORIGIN\"\n";
        $newHtaccess .= "Header set X-XSS-Protection \"1; mode=block\"\n";
        
        file_put_contents($htaccessPath, $newHtaccess);
        echo "<p style='color: green;'>.htaccess updated with RewriteBase</p>";
        echo "<h3>New .htaccess:</h3>";
        echo "<pre>" . htmlspecialchars($newHtaccess) . "</pre>";
    } else {
        echo "<p style='color: green;'>.htaccess already has RewriteBase directive</p>";
    }
} else {
    echo "<p style='color: red;'>.htaccess file not found!</p>";
}

echo "<hr>";
echo "<h3>Testing URLs:</h3>";
echo "<ul>";
echo "<li><a href='/animalcare/public/'>Home (with .htaccess)</a></li>";
echo "<li><a href='/animalcare/public/index.php/'>Home (direct to index.php)</a></li>";
echo "<li><a href='/animalcare/public/test-route'>Test Route (should work if .htaccess works)</a></li>";
echo "<li><a href='/animalcare/public/index.php/test-route'>Test Route (direct to index.php)</a></li>";
echo "</ul>";

echo "<h3>Diagnostic Information:</h3>";
echo "<p>Document Root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'N/A') . "</p>";
echo "<p>Request URI: " . ($_SERVER['REQUEST_URI'] ?? 'N/A') . "</p>";
echo "<p>Script Name: " . ($_SERVER['SCRIPT_NAME'] ?? 'N/A') . "</p>";

// Check if we're in a subdirectory
$currentPath = $_SERVER['REQUEST_URI'] ?? '';
if (strpos($currentPath, '/animalcare/') !== false) {
    echo "<p style='color: blue;'>Detected subdirectory path: /animalcare/</p>";
    echo "<p>This means RewriteBase should be set to: <code>/animalcare/public/</code></p>";
}
?>