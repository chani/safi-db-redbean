<?php

/**
 * Safi Microframework - safi-db-redbean
 * @author Jean Bruenn
 * @copyright 2026 All Rights Reserved
 * @see https://github.com/chani/safi-db-redbean
 */

declare(strict_types=1);

// Fallback for PDO::MYSQL_ATTR_INIT_COMMAND (driver option 1002).
// Ensures compatibility if pdo_mysql extension is omitted in CLI/testing environments.
if (!defined('PDO::MYSQL_ATTR_INIT_COMMAND')) {
    define('PDO::MYSQL_ATTR_INIT_COMMAND', 1002);
}
