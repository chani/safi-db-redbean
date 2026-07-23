<?php

/**
 * Safi Microframework - safi-db-redbean
 * @author Jean Bruenn
 * @copyright 2026 All Rights Reserved
 * @see https://github.com/chani/safi-db-redbean
 */

declare(strict_types=1);

namespace Safi\Extensions\DbRedBean\Events;

final readonly class SlowQueryEvent
{
    public function __construct(
        public string $action,
        public string $details,
        public float $duration,
    ) {}
}
