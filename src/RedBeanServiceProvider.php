<?php

/**
 * Safi Microframework - safi-db-redbean
 * @author Jean Bruenn
 * @copyright 2026 All Rights Reserved
 * @see https://github.com/chani/safi-db-redbean
 */

declare(strict_types=1);

namespace Safi\Extensions\DbRedBean;

use Psr\Container\ContainerInterface;
use Safi\Core\Contracts\ContainerRegistrarInterface;
use Safi\Core\Contracts\DatabaseDriverInterface;
use Safi\Core\Contracts\ServiceProviderInterface;

final class RedBeanServiceProvider implements ServiceProviderInterface
{
    public function __construct(
        private readonly string $dsn = 'sqlite::memory:',
        private readonly string $mode = 'local',
    ) {}

    #[\Override]
    public function register(ContainerRegistrarInterface $registrar): void
    {
        $registrar->set(DatabaseDriverInterface::class, fn(ContainerInterface $container): DatabaseDriverInterface => new RedBeanDatabaseDriver(
            $this->dsn,
            $this->mode,
        ));
    }

    #[\Override]
    public function boot(ContainerInterface $container): void
    {
        /** @var DatabaseDriverInterface $driver */
        $driver = $container->get(DatabaseDriverInterface::class);
        $driver->connect($this->dsn, $this->mode);
    }
}
