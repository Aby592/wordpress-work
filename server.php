<?php
// server.php

$port = 8000;
echo "Serving at port $port\n";
echo "Press Ctrl+C to stop.\n";

// Launch PHP's built-in web server and point it to router.php
system("php -S 0.0.0.0:$port router.php");
?>
