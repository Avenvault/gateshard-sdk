<?php
declare(strict_types=1);

/** @var \App\Core\Router\Router $router */
/** @var \Gateshard\SDK\HookManager $hooks */

// Render a Latte template located in plugins/hello-banner/templates/hello.latte
$router->get('/hello-plugin', static fn(): string => $router->render('hello-plugin-page', [
    'heading' => 'Hello from HelloBannerPlugin',
    'message' => 'This page was registered in src/routes/web.php and rendered via Latte.',
]));

// JSON endpoint example
$router->get('/api/hello-plugin', static function (): string {
    header('Content-Type: application/json; charset=utf-8');
    return json_encode([
        'plugin' => 'hello-banner',
        'status' => 'active',
    ], JSON_THROW_ON_ERROR);
});