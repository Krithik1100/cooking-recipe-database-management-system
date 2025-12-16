<?php
// This file is for testing caching issues
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

echo "This is a test page. Current time: " . date("Y-m-d H:i:s") . "<br>";
echo "PHP Version: " . phpversion() . "<br>";
echo "If you refresh and see a different time, your cache is working correctly.<br>";
echo "File modification time: " . date("Y-m-d H:i:s", filemtime(__FILE__)) . "<br>";
echo "File path: " . __FILE__ . "<br>";
?> 