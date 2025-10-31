<?php
use App\Core\App;
use App\Core\Config;
use App\Core\Container;
use App\Core\ErrorHandler;
use App\Core\Logger;
use App\Support\Path;

// Composer autoload
require_once __DIR__ . '/../vendor/autoload.php';

// Establish project base path
Path::setBase(dirname(__DIR__));

// Load configuration
$config = new Config(Path::config());

// Set timezone
$tz = (string) $config->get('timezone', 'UTC');
if ($tz) {
    @date_default_timezone_set($tz);
}

// Prepare logger based on config
$logCfg = (array) $config->get('logging', []);
$logFile = isset($logCfg['path']) ? (string) $logCfg['path'] : 'logs/app.log';
$logLevel = isset($logCfg['level']) ? (string) $logCfg['level'] : 'debug';
$logMax = isset($logCfg['max_bytes']) ? (int) $logCfg['max_bytes'] : 5 * 1024 * 1024;
$logPerm = isset($logCfg['permissions']) ? (int) $logCfg['permissions'] : 0644;
$logger = new Logger($logFile, $logLevel, $logMax, $logPerm);

// Build container and register core services
$container = new Container();
$container->instance('config', $config);
$container->instance('logger', $logger);
$container->bind('error_handler', function ($c) {
    return new ErrorHandler($c->get('config'), $c->get('logger'));
});
$container->bind('app', function ($c) {
    return new App($c);
});

// Register global error handling
/** @var ErrorHandler $eh */
$eh = $container->get('error_handler');
$eh->register();

// Log bootstrap
$logger->info('Application booted', [
    'env' => $config->get('env'),
    'debug' => $config->get('debug'),
    'timezone' => $tz,
]);

// Return the App instance for the caller
return $container->get('app');
