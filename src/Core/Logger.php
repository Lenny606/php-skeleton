<?php
namespace App\Core;

use App\Support\Path;
use DateTimeImmutable;
use Throwable;

class Logger
{
    const LEVEL_DEBUG = 100;
    const LEVEL_INFO = 200;
    const LEVEL_WARNING = 300;
    const LEVEL_ERROR = 400;

    /** @var array<string,int> */
    private $levels = [
        'debug' => self::LEVEL_DEBUG,
        'info' => self::LEVEL_INFO,
        'warning' => self::LEVEL_WARNING,
        'error' => self::LEVEL_ERROR,
    ];

    /** @var string */
    private $file;
    /** @var int */
    private $minLevel;
    /** @var int */
    private $maxBytes;
    /** @var int */
    private $permissions;

    /**
     * @param string $file Log file path (relative to base or absolute)
     * @param string $level Minimum level name
     * @param int $maxBytes Rotate when exceeding this size
     * @param int $permissions File permissions for new files
     */
    public function __construct($file, $level = 'debug', $maxBytes = 5242880, $permissions = 0644)
    {
        $this->file = $this->resolvePath($file);
        $this->minLevel = $this->levelToInt($level);
        $this->maxBytes = (int) $maxBytes;
        $this->permissions = (int) $permissions;
        $this->ensureDirectory();
    }

    /** @param string $message */
    public function debug($message, array $context = []) { $this->log('debug', $message, $context); }
    /** @param string $message */
    public function info($message, array $context = []) { $this->log('info', $message, $context); }
    /** @param string $message */
    public function warning($message, array $context = []) { $this->log('warning', $message, $context); }
    /** @param string $message */
    public function error($message, array $context = []) { $this->log('error', $message, $context); }

    /**
     * @param string $level
     * @param string $message
     * @param array $context
     */
    public function log($level, $message, array $context = [])
    {
        $levelInt = $this->levelToInt($level);
        if ($levelInt < $this->minLevel) {
            return;
        }

        $time = new DateTimeImmutable('now');
        $timestamp = $time->format('Y-m-d H:i:s');
        $levelName = strtoupper($level);
        $interpolated = $this->interpolate($message, $context);

        $line = sprintf("[%s] %s: %s", $timestamp, $levelName, $interpolated);
        if (!empty($context['exception']) && $context['exception'] instanceof Throwable) {
            $ex = $context['exception'];
            $line .= sprintf("\n%s: %s in %s:%d\nStack trace:\n%s",
                get_class($ex), $ex->getMessage(), $ex->getFile(), $ex->getLine(), $ex->getTraceAsString()
            );
        }
        $line .= "\n";

        $this->rotateIfNeeded();
        $this->write($line);
    }

    private function ensureDirectory()
    {
        $dir = dirname($this->file);
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }

    private function resolvePath($file)
    {
        if ($this->isAbsolutePath($file)) {
            return $file;
        }
        return Path::base($file);
    }

    private function isAbsolutePath($path)
    {
        if (DIRECTORY_SEPARATOR === '/') {
            return isset($path[0]) && $path[0] === '/';
        }
        // Windows absolute (e.g., C:\ or \\server\share)
        return (strlen($path) > 1 && ctype_alpha($path[0]) && $path[1] === ':') || (isset($path[0], $path[1]) && $path[0] === '\\' && $path[1] === '\\');
    }

    private function levelToInt($level)
    {
        $level = strtolower((string) $level);
        return isset($this->levels[$level]) ? $this->levels[$level] : self::LEVEL_DEBUG;
    }

    private function interpolate($message, array $context)
    {
        if (strpos($message, '{') === false) {
            return $message . (!empty($context) ? ' ' . json_encode($this->sanitizeContext($context)) : '');
        }
        $replace = [];
        foreach ($context as $key => $val) {
            if (is_null($val) || is_scalar($val) || (is_object($val) && method_exists($val, '__toString'))) {
                $replace['{' . $key . '}'] = (string) $val;
            }
        }
        $msg = strtr($message, $replace);
        return $msg;
    }

    private function sanitizeContext(array $context)
    {
        $clean = [];
        foreach ($context as $k => $v) {
            if ($v instanceof Throwable) {
                $clean[$k] = [
                    'exception' => get_class($v),
                    'message' => $v->getMessage(),
                    'file' => $v->getFile(),
                    'line' => $v->getLine(),
                ];
            } elseif (is_array($v) || is_object($v)) {
                $clean[$k] = json_decode(json_encode($v), true);
            } else {
                $clean[$k] = $v;
            }
        }
        return $clean;
    }

    private function rotateIfNeeded()
    {
        if ($this->maxBytes <= 0) {
            return;
        }
        if (is_file($this->file) && filesize($this->file) >= $this->maxBytes) {
            $i = 1;
            $rotated = $this->file . '.' . date('Ymd_His') . '.' . $i;
            while (file_exists($rotated)) {
                $i++;
                $rotated = $this->file . '.' . date('Ymd_His') . '.' . $i;
            }
            @rename($this->file, $rotated);
        }
    }

    private function write($line)
    {
        $fp = @fopen($this->file, 'ab');
        if ($fp === false) {
            return; // fail silently
        }
        if (file_exists($this->file)) {
            @chmod($this->file, $this->permissions);
        }
        // acquire lock and write
        if (flock($fp, LOCK_EX)) {
            fwrite($fp, $line);
            fflush($fp);
            flock($fp, LOCK_UN);
        } else {
            fwrite($fp, $line);
        }
        fclose($fp);
    }
}
