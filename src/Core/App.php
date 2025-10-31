<?php
namespace App\Core;

class App
{
    /** @var Container */
    private $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    /**
     * Get the DI container.
     * @return Container
     */
    public function container()
    {
        return $this->container;
    }
}
