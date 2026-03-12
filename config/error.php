<?php

// show all errors internally
error_reporting(E_ALL);

// do NOT show errors to users
ini_set('display_errors', 0);

// enable logging
ini_set('log_errors', 1);

// location of error log file
ini_set('error_log', __DIR__ . '/../logs/php_errors.log');

?>