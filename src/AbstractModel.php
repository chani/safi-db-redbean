<?php

/**
 * Safi Microframework - safi-db-redbean
 * @author Jean Bruenn
 * @copyright 2026 All Rights Reserved
 * @see https://github.com/chani/safi-db-redbean
 */

declare(strict_types=1);

namespace Safi\Extensions\DbRedBean;

use Safi\Core\Contracts\ModelInterface;
use stdClass;

abstract class AbstractModel implements ModelInterface
{
    public function __construct(protected mixed $entity = null)
    {
        $this->entity = $entity ?? new stdClass();
    }

    #[\Override]
    public function unwrap(): mixed
    {
        return $this->entity;
    }

    #[\Override]
    public function getId(): int
    {
        $id = $this->getProperty('id', 0);
        return is_numeric($id) ? (int) $id : 0;
    }

    protected function getProperty(string $property, mixed $default = null): mixed
    {
        if (is_object($this->entity)) {
            /** @phpstan-ignore property.notFound */
            return $this->entity->{$property} ?? $default;
        }

        return $default;
    }

    protected function setProperty(string $property, mixed $value): void
    {
        if (!is_object($this->entity)) {
            $this->entity = new stdClass();
        }

        /** @phpstan-ignore property.notFound */
        $this->entity->{$property} = $value;
    }
}
