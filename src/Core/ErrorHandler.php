<?php
namespace App\Core;

class ErrorHandler
{
    /** @var Config */
    private $config;
    /** @var Logger */
    private $logger;

    public function __construct(Config $config, Logger $logger)
    {
        $this->config = $config;
        $this->logger = $logger;
    }

    public function register()
    {
        // Convert all errors to ErrorException
        set_error_handler(function ($severity, $message, $file = null, $line = null) {
            if (!(error_reporting() & $severity)) {
                return false; // respect @-silence
            }
            throw new \ErrorException($message, 0, $severity, (string)$file, (int)$line);
        });

        set_exception_handler(function ($e) {
            $this->handleException($e);
        });

        register_shutdown_function(function () {
            $error = error_get_last();
            if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
                $ex = new \ErrorException($error['message'], 0, $error['type'], $error['file'], $error['line']);
                $this->handleException($ex);
            }
        });
    }

    public function handleException($e)
    {
        // Log detailed error
        $this->logger->error('Unhandled exception: {msg}', ['msg' => $e->getMessage(), 'exception' => $e]);

        $debug = (bool) $this->config->get('debug', false);
        $isCli = php_sapi_name() === 'cli';

        if ($isCli) {
            // CLI output
            if ($debug) {
                fwrite(STDERR, sprintf("%s in %s:%d\n%s\n", $e->getMessage(), $e->getFile(), $e->getLine(), $e->getTraceAsString()));
            } else {
                fwrite(STDERR, "An error occurred. Check logs for details.\n");
            }
        } else {
            // HTTP output
            http_response_code(500);
            if ($debug) {
                header('Content-Type: text/plain; charset=utf-8');
                echo sprintf("%s in %s:%d\n\n%s", $e->getMessage(), $e->getFile(), $e->getLine(), $e->getTraceAsString());
            } else {
                header('Content-Type: text/html; charset=utf-8');
                echo '<h1>Server Error</h1><p>Something went wrong. Please try again later.</p>';
            }
        }
    }
}
