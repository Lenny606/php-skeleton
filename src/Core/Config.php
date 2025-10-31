<?php
namespace App\Core;

use App\Support\Path;

class Config
{
    /** @var array<string,mixed> */
    private $items = [];

    /**
     * @param string|null $path Path to config directory; defaults to base/config
     */
    public function __construct($path = null)
    {
        $dir = $path ?: Path::config();
        $appFile = $dir . DIRECTORY_SEPARATOR . 'app.php';
        if (is_file($appFile)) {
            /** @var array $data */
            $data = require $appFile;
            if (is_array($data)) {
                $this->items = $data;
            }
        }
    }

    /**
     * Get a configuration value using dot notation.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function get($key, $default = null)
    {
        if ($key === null || $key === '') {
            return $this->items;
        }

        $segments = explode('.', $key);
        $value = $this->items;

        foreach ($segments as $segment) {
            if (is_array($value) && array_key_exists($segment, $value)) {
                $value = $value[$segment];
            } else {
                return $default;
            }
        }

        return $value;
    }
}
