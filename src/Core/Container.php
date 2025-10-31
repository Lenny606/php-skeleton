<?php
namespace App\Core;

/**
 * Very small service container / registry.
 */
class Container
{
    /** @var array<string, callable|mixed> */
    private $bindings = [];

    /** @var array<string, mixed> */
    private $instances = [];

    /**
     * Bind a resolver or value.
     * @param string $id
     * @param callable|mixed $concrete
     * @param bool $shared If true, resolves once and shares the instance
     * @return void
     */
    public function bind($id, $concrete, $shared = true)
    {
        $this->bindings[$id] = ['concrete' => $concrete, 'shared' => (bool)$shared];
    }

    /**
     * Register a pre-built instance.
     * @param string $id
     * @param mixed $instance
     * @return void
     */
    public function instance($id, $instance)
    {
        $this->instances[$id] = $instance;
    }

    /**
     * Resolve an entry.
     * @param string $id
     * @return mixed
     */
    public function get($id)
    {
        if (array_key_exists($id, $this->instances)) {
            return $this->instances[$id];
        }
        if (!array_key_exists($id, $this->bindings)) {
            throw new \InvalidArgumentException("Container entry not found: {$id}");
        }
        $entry = $this->bindings[$id];
        $concrete = $entry['concrete'];
        $value = is_callable($concrete) ? $concrete($this) : $concrete;
        if ($entry['shared']) {
            $this->instances[$id] = $value;
        }
        return $value;
    }
}
