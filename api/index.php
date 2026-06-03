<?php

// Forward Vercel requests to CakePHP
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/../webroot/index.php';
$_SERVER['DOCUMENT_ROOT'] = __DIR__ . '/../webroot';
$_SERVER['REQUEST_URI'] = $_SERVER['REQUEST_URI'] ?? '/';

require __DIR__ . '/../webroot/index.php';
