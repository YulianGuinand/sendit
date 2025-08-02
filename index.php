<?php
require 'vendor/autoload.php';


$router = new AltoRouter();
$router->setBasePath('');
// map homepage
$router->map('GET', '/', function () {
  require __DIR__ . '/app/index.php';
});
$router->map('GET', '/download', function () {
  require __DIR__ . '/app/download.php';
});
$router->map('GET', '/upload-success', function () {
  require __DIR__ . '/app/upload-success.php';
});

// Auth routes
$router->map('GET', '/sign-in', function () {
  require __DIR__ . '/app/auth/sign-in.php';
});
$router->map('GET', '/sign-up', function () {
  require __DIR__ . '/app/auth/sign-up.php';
});

// Profile routes
$router->map('GET', '/profile', function () {
  require __DIR__ . '/app/auth/profile/showInfos.php';
});

// Dashboard routes
$router->map('GET', '/dashboard', function () {
  require __DIR__ . '/app/dashboard/index.php';
});
$router->map('GET', '/dashboard/rafts', function () {
  require __DIR__ . '/app/dashboard/rafts/index.php';
});

$router->map('GET', '/download/[**:token]', function ($token) {
  require __DIR__ . '/app/rafts/downloadRafts.php';
});


$match = $router->match();

if ($match && is_callable($match['target'])) {
  call_user_func_array($match['target'], $match['params']);
} else {
  http_response_code(404);
  require __DIR__ . '/app/error.php';
}
