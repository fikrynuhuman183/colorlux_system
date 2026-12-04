<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);

// This file allows us to emulate Apache's "mod_rewrite" functionality from the
// built-in PHP web server. This provides a convenient way to test a Laravel
// application without having installed a "real" web server software here.
// Mirror the .htaccess deny rules: no dotfiles (.env, .git), SQL dumps or logs.
if (preg_match('#/\.|\.(sql|log)$#i', $uri)) {
    http_response_code(404);
    return true;
}

if ($uri !== '/' && is_file(__DIR__.$uri)) {
    return false;
}

require_once __DIR__ . '/index.php';
