<?php
// Front controller

/** @var \App\Core\App $app */
$app = require __DIR__ . '/../bootstrap/app.php';

$container = $app->container();
/** @var \App\Core\Config $config */
$config = $container->get('config');
/** @var \App\Core\Logger $logger */
$logger = $container->get('logger');

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Simple demo router (you can replace with your own)
switch ($uri) {
    case '/':
        header('Content-Type: text/html; charset=utf-8');
        echo '<h1>Welcome to ' . htmlspecialchars((string)$config->get('name', 'PHP Skeleton')) . '</h1>';
        echo '<p>Environment: ' . htmlspecialchars((string)$config->get('env', 'local')) . '</p>';
        echo '<p>Debug: ' . ( $config->get('debug', false) ? 'on' : 'off') . '</p>';
        echo '<p>Try <a href="/info">/info</a> or <a href="/error">/error</a>.</p>';
        break;

    case '/info':
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'app' => $config->get('name', 'PHP Skeleton'),
            'env' => $config->get('env', 'local'),
            'debug' => (bool)$config->get('debug', false),
            'time' => date('c'),
        ], JSON_PRETTY_PRINT);
        break;

    case '/error':
        // Demonstrate error handling
        $logger->info('Triggering demo error');
        // This will be handled by ErrorHandler
        throw new \RuntimeException('Demo exception for error handler');

    default:
        http_response_code(404);
        header('Content-Type: text/plain; charset=utf-8');
        echo "404 Not Found: {$uri}";
}
