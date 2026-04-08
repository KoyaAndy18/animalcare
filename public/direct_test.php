<?php
// Direct test without .htaccess dependency
echo "<h1>Direct Test - Bypassing .htaccess</h1>";
echo "<p>This file tests Slim routing directly without relying on .htaccess</p>";

// Include the main index.php but capture output
ob_start();
require __DIR__ . '/index.php';
$output = ob_get_clean();

echo "<h3>Test Results:</h3>";
echo "<p>If you see this message, the direct test is working.</p>";
echo "<p>The main index.php was included above.</p>";

echo "<h3>Test Links (these should work even if .htaccess fails):</h3>";
echo "<ul>";
echo "<li><a href='index.php/test-route'>Test Route via index.php</a></li>";
echo "<li><a href='index.php/'>Home via index.php</a></li>";
echo "<li><a href='index.php/about'>About via index.php</a></li>";
echo "<li><a href='index.php/login'>Login via index.php</a></li>";
echo "</ul>";

echo "<h3>Important Note:</h3>";
echo "<p>If the links above work but the clean URLs (without index.php) don't work, then the issue is definitely with .htaccess/mod_rewrite configuration.</p>";
echo "<p>Solution: Make sure .htaccess has the correct RewriteBase for your subdirectory.</p>";

// Show current URL info
echo "<h3>Current URL Information:</h3>";
echo "<pre>";
echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'N/A') . "\n";
echo "SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'N/A') . "\n";
echo "PHP_SELF: " . ($_SERVER['PHP_SELF'] ?? 'N/A') . "\n";
echo "</pre>";
?>