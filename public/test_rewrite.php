<?php
echo "Test Rewrite Working!<br>";
echo "If you can see this, mod_rewrite is NOT working (or this file exists).<br>";
echo "If you get a 404 when accessing a non-existent file, mod_rewrite IS working.<br>";
echo "<br>Current URL: " . $_SERVER['REQUEST_URI'] . "<br>";
echo "Script: " . $_SERVER['PHP_SELF'] . "<br>";
?>