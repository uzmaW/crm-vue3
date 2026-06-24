<?php

declare(strict_types=1);

// Set up the environment for PHP built-in server
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/index.php';

// Route all requests through index.php
require __DIR__ . '/index.php';
