<?php

/**
 * Inane: Db
 *
 * Some helpers for database task and query construction.
 *
 * $Id$
 *
 * $Date$
 *
 * PHP version 8.6
 *
 * @author   Philip Michael Raab<philip@inane.co.za>
 * @package  inanepain\db
 * @category db
 *
 * @license  UNLICENSE
 * @license  https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types = 1);

namespace Inane\Db\Adapter;

use Inane\Db\Adapter\Driver\AbstractDriver;
use Inane\Db\Adapter\Driver\DriverInterface;

/**
 * Adapter Interface
 *
 * @version $Version$
 */
interface AdapterInterface {
    /**
     * Retrieves the database driver instance.
     *
     * @return DriverInterface|AbstractDriver The driver used by the adapter.
     */
    public function getDriver(): DriverInterface;
}
