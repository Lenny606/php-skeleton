<?php
namespace App\Support;

final class Path
{
    /** @var string|null */
    private static $basePath = null;

    /**
     * @param string $path
     * @return void
     */
    public static function setBase($path)
    {
        self::$basePath = rtrim($path, DIRECTORY_SEPARATOR);
    }

    /**
     * @param string $path
     * @return string
     */
    public static function base($path = '')
    {
        $base = self::$basePath !== null ? self::$basePath : dirname(__DIR__, 2);
        return $path ? $base . DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR) : $base;
    }

    /**
     * @param string $path
     * @return string
     */
    public static function config($path = '')
    {
        return self::base('config' . ($path ? DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR) : ''));
    }

    /**
     * @param string $path
     * @return string
     */
    public static function storage($path = '')
    {
        return self::base(($path ? ltrim($path, DIRECTORY_SEPARATOR) : ''));
    }

    /**
     * @param string $file
     * @return string
     */
    public static function logs($file = '')
    {
        return self::base('logs' . ($file ? DIRECTORY_SEPARATOR . ltrim($file, DIRECTORY_SEPARATOR) : ''));
    }
}
