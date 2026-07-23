<?php

declare(strict_types=1);

namespace Safi\Extensions\DbRedBean\Tests;

use PHPUnit\Framework\TestCase;
use Safi\Extensions\DbRedBean\RedBeanDatabaseDriver;
use Safi\Extensions\DbRedBean\RedBeanModel;

final class TestUser extends RedBeanModel
{
    public function getName(): string
    {
        return is_string($this->bean->name ?? null) ? $this->bean->name : '';
    }

    public function setName(string $name): void
    {
        $this->bean->name = $name;
    }
}

final class RedBeanDatabaseDriverTest extends TestCase
{
    private RedBeanDatabaseDriver $driver;

    protected function setUp(): void
    {
        $this->driver = new RedBeanDatabaseDriver('sqlite::memory:');
    }

    public function testDispensesStoresAndLoadsModel(): void
    {
        /** @var TestUser $user */
        $user = $this->driver->dispenseModel(TestUser::class);
        $user->setName('Alice');

        $id = $this->driver->storeModel($user);
        $this->assertGreaterThan(0, $id);

        /** @var TestUser $loaded */
        $loaded = $this->driver->loadModel(TestUser::class, $id);
        $this->assertSame($id, $loaded->getId());
        $this->assertSame('Alice', $loaded->getName());
    }

    public function testTrashesModel(): void
    {
        /** @var TestUser $user */
        $user = $this->driver->dispenseModel(TestUser::class);
        $user->setName('Bob');
        $id = $this->driver->storeModel($user);

        $this->driver->trashModel($user);

        /** @var TestUser $loaded */
        $loaded = $this->driver->loadModel(TestUser::class, $id);
        $this->assertSame(0, $loaded->getId());
    }

    public function testExecutesRawQueries(): void
    {
        $this->driver->exec('CREATE TABLE test_table (id INTEGER PRIMARY KEY, title TEXT)');
        $this->driver->exec('INSERT INTO test_table (title) VALUES (?)', ['Item 1']);

        $rows = $this->driver->query('SELECT * FROM test_table');
        $this->assertCount(1, $rows);
        $this->assertSame('Item 1', $rows[0]['title'] ?? null);
    }
}
