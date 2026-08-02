<?php

declare(strict_types=1);

namespace Safi\Extensions\DbRedBean;

use RedBeanPHP\OODBBean;
use RedBeanPHP\R;
use Safi\Core\Contracts\ModelInterface;

abstract class RedBeanModel implements ModelInterface
{
    protected OODBBean $bean;

    public function __construct(?OODBBean $bean = null)
    {
        if (!$bean instanceof \RedBeanPHP\OODBBean) {
            if (!R::hasDatabase('default')) {
                R::setup('sqlite::memory:');
            }

            $parts = explode('\\', static::class);
            $shortName = strtolower((string) preg_replace('/[^a-zA-Z0-9]/', '', end($parts)));
            $type = $shortName !== '' ? $shortName : 'temp';

            $dispensed = R::dispense($type);
            if (is_array($dispensed)) {
                $first = current($dispensed);
                $bean = $first instanceof OODBBean ? $first : new OODBBean();
            } else {
                $bean = $dispensed;
            }
        }

        $this->bean = $bean;
    }

    #[\Override]
    public function unwrap(): OODBBean
    {
        return $this->bean;
    }

    #[\Override]
    public function getId(): int
    {
        $id = $this->bean->id ?? 0;
        return is_numeric($id) ? (int) $id : 0;
    }

    protected function getProperty(string $property, mixed $default = null): mixed
    {
        return $this->bean->{$property} ?? $default;
    }

    protected function setProperty(string $property, mixed $value): void
    {
        $this->bean->{$property} = $value;
    }
}
