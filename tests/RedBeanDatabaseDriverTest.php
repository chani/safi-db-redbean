<?php

declare(strict_types=1);

namespace Safi\Extensions\DbRedBean\Tests;

use PHPUnit\Framework\TestCase;
use RedBeanPHP\R;
use Safi\Extensions\DbRedBean\RedBeanDatabaseDriver;
use Safi\Extensions\DbRedBean\RedBeanModel;

final class TestUser extends RedBeanModel
{
    public string $name {
        get {
            $val = $this->getProperty('name', '');
            return is_string($val) ? $val : '';
        }
        set {
            $this->setProperty('name', $value);
        }
    }

    public string $role {
        get {
            $val = $this->getProperty('role', 'user');
            return is_string($val) ? $val : 'user';
        }
        set {
            $this->setProperty('role', $value);
        }
    }
}

final class RedBeanDatabaseDriverTest extends TestCase
{
    private RedBeanDatabaseDriver $driver;

    protected function setUp(): void
    {
        $this->driver = new RedBeanDatabaseDriver('sqlite::memory:');
        R::freeze(false);
    }

    public function testDispensesStoresAndLoadsModel(): void
    {
        $user = $this->driver->dispenseModel(TestUser::class);
        $user->name = 'Alice';

        $id = $this->driver->storeModel($user);
        $this->assertGreaterThan(0, $id);

        $loaded = $this->driver->loadModel(TestUser::class, $id);
        $this->assertSame($id, $loaded->getId());
        $this->assertSame('Alice', $loaded->name);
    }

    public function testFindsAndCountsModels(): void
    {
        $u1 = $this->driver->dispenseModel(TestUser::class);
        $u1->name = 'Bob';
        $u1->role = 'admin';
        $this->driver->storeModel($u1);

        $u2 = $this->driver->dispenseModel(TestUser::class);
        $u2->name = 'Charlie';
        $u2->role = 'user';
        $this->driver->storeModel($u2);

        $admins = $this->driver->findModels(TestUser::class, 'role = ?', ['admin']);
        $this->assertCount(1, $admins);
        $this->assertSame('Bob', $admins[0]->name);

        $count = $this->driver->countModels(TestUser::class, 'role = ?', ['admin']);
        $this->assertSame(1, $count);

        $one = $this->driver->findOneModel(TestUser::class, 'name = ?', ['Charlie']);
        $this->assertNotNull($one);
        $this->assertSame('Charlie', $one->name);
    }

    public function testTransactionCommitsAndRollsBack(): void
    {
        // Warmup: Populate schema to prevent DDL implicit COMMITS during fluid creation inside transaction
        $init = $this->driver->dispenseModel(TestUser::class);
        $init->name = 'InitUser';
        $init->role = 'system';
        $this->driver->storeModel($init);

        R::freeze(true);

        try {
            // 1. Successful transaction
            $this->driver->transaction(function (RedBeanDatabaseDriver $db): void {
                $u = $db->dispenseModel(TestUser::class);
                $u->name = 'TxUser';
                $u->role = 'user';
                $db->storeModel($u);
            });

            $this->assertSame(1, $this->driver->countModels(TestUser::class, 'name = ?', ['TxUser']));

            // 2. Failed transaction (Rollback)
            try {
                $this->driver->transaction(function (RedBeanDatabaseDriver $db): never {
                    $u = $db->dispenseModel(TestUser::class);
                    $u->name = 'RollbackUser';
                    $u->role = 'user';
                    $db->storeModel($u);
                    throw new \RuntimeException('Database error');
                });
            } catch (\Throwable) {
                // Expected exception
            }

            $this->assertSame(0, $this->driver->countModels(TestUser::class, 'name = ?', ['RollbackUser']));
        } finally {
            R::freeze(false);
        }
    }

    public function testTrashesModel(): void
    {
        $user = $this->driver->dispenseModel(TestUser::class);
        $user->name = 'Dave';
        $id = $this->driver->storeModel($user);

        $this->driver->trashModel($user);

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
