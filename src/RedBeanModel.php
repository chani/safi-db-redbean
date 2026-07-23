<?php

/**
 * Safi Microframework - safi-db-redbean
 * @author Jean Bruenn
 * @copyright 2026 All Rights Reserved
 * @see https://github.com/chani/safi-db-redbean
 */

declare(strict_types=1);

namespace Safi\Extensions\DbRedBean;

use RedBeanPHP\OODBBean;
use Safi\Core\Contracts\ModelInterface;

abstract class RedBeanModel implements ModelInterface
{
    public function __construct(protected OODBBean $bean) {}

    public function unwrap(): OODBBean
    {
        return $this->bean;
    }

    public function getId(): int
    {
        $id = $this->bean->id ?? 0;
        return is_numeric($id) ? (int) $id : 0;
    }
}
