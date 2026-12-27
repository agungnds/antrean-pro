<?php

// Vercel routes requests through /api/index.php; reset SCRIPT_NAME so Symfony
// does not strip the /api prefix from routes like /api/login and /api/register.
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

require __DIR__ . '/../public/index.php';
