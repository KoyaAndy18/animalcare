<?php
echo "<h1>Simple Test Page</h1>";
echo "<p>If you can see this, PHP is working and the file is accessible.</p>";
echo "<p>Current URL: " . ($_SERVER['REQUEST_URI'] ?? 'N/A') . "</p>";
echo "<p>Try these links to test routing:</p>";
echo "<ul>";
echo "<li><a href='/animalcare/public/'>Home (should work if .htaccess works)</a></li>";
echo "<li><a href='/animalcare/public/index.php/'>Home via index.php</a></li>";
echo "<li><a href='/animalcare/public/index.php/about'>About via index.php</a></li>";
echo "<li><a href='/animalcare/public/about'>About (should 404 if .htaccess not working)</a></li>";
echo "</ul>";

// Check if .htaccess is being processed
if (isset($_SERVER['REDIRECT_STATUS']) || isset($_SERVER['REDIRECT_URL'])) {
    echo "<p style='color: green;'><strong>.htaccess IS being processed</strong></p>";
} else {
    echo "<p style='color: red;'><strong>.htaccess may NOT be processed</strong></p>";
}

// Check Apache modules
if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    if (in_array('mod_rewrite', $modules)) {
        echo "<p style='color: green;'>mod_rewrite module is loaded</p>";
    } else {
        echo "<p style='color: red;'>mod_rewrite module is NOT loaded</p>";
    }
}
?>