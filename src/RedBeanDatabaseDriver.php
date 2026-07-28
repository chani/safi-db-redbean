<?php

/**
 * Safi Microframework - safi-db-redbean
 * @author Jean Bruenn
 * @copyright 2026 All Rights Reserved
 * @see https://github.com/chani/safi-db-redbean
 */

declare(strict_types=1);

namespace Safi\Extensions\DbRedBean;

use Psr\Log\LoggerInterface;
use RedBeanPHP\OODBBean;
use RedBeanPHP\R;
use Safi\Core\Contracts\DatabaseDriverInterface;
use Safi\Core\Contracts\ModelInterface;
use Safi\Core\Event\EventDispatcher;
use Safi\Extensions\DbRedBean\Events\SlowQueryEvent;

final class RedBeanDatabaseDriver implements DatabaseDriverInterface
{
    private ?EventDispatcher $dispatcher = null;

    public function __construct(
        private string $dsn = 'sqlite::memory:',
        private string $mode = 'local',
        private readonly ?LoggerInterface $logger = null,
    ) {
        $this->connect($this->dsn, $this->mode);
    }

    #[\Override]
    public function connect(string $dsn, string $mode = 'local'): void
    {
        $this->dsn = $dsn;
        $this->mode = $mode;

        if (!R::hasDatabase('default')) {
            R::setup($this->dsn);
            R::useWriterCache(true);

            if ($this->mode === 'production') {
                R::freeze(true);
                $this->logger?->info('RedBeanPHP fluid schema mode frozen for production.');
            }
        }
    }

    public function setEventDispatcher(EventDispatcher $dispatcher): void
    {
        $this->dispatcher = $dispatcher;
    }

    #[\Override]
    public function exec(string $sql, array $bindings = []): int
    {
        $start = microtime(true);
        $affectedRows = R::exec($sql, $bindings);
        $duration = (microtime(true) - $start) * 1000.0;

        $this->checkSlowQuery('EXEC', $sql, $duration);

        return $affectedRows;
    }

    #[\Override]
    public function transaction(callable $callback): mixed
    {
        R::begin();
        try {
            $result = $callback($this);
            R::commit();
            return $result;
        } catch (\Throwable $e) {
            R::rollback();
            throw $e;
        }
    }

    #[\Override]
    public function query(string $sql, array $bindings = []): array
    {
        $start = microtime(true);
        /** @var array<int, array<string, mixed>> $result */
        $result = R::getAll($sql, $bindings);
        $duration = (microtime(true) - $start) * 1000.0;

        $this->checkSlowQuery('QUERY', $sql, $duration);

        return $result;
    }

    /**
     * @template T of ModelInterface
     * @param class-string<T> $modelClass
     * @return T
     */
    #[\Override]
    public function dispenseModel(string $modelClass): ModelInterface
    {
        $table = $this->getTableName($modelClass);
        $bean = R::dispense($table);

        return new $modelClass($bean);
    }

    /**
     * @template T of ModelInterface
     * @param class-string<T> $modelClass
     * @return T
     */
    #[\Override]
    public function loadModel(string $modelClass, int $id): ModelInterface
    {
        $table = $this->getTableName($modelClass);
        $bean = R::load($table, $id);

        return new $modelClass($bean);
    }

    /**
     * @template T of ModelInterface
     * @param class-string<T> $modelClass
     * @param array<int|string, mixed> $bindings
     * @return array<int, T>
     */
    #[\Override]
    public function findModels(string $modelClass, string $criteria = '', array $bindings = []): array
    {
        $table = $this->getTableName($modelClass);
        /** @phpstan-ignore argument.type */
        $beans = R::find($table, $criteria, $bindings);

        $models = [];
        foreach ($beans as $bean) {
            $models[] = new $modelClass($bean);
        }

        return $models;
    }

    #[\Override]
    public function countModels(string $modelClass, string $criteria = '', array $bindings = []): int
    {
        $table = $this->getTableName($modelClass);
        /** @phpstan-ignore argument.type */
        return (int) R::count($table, $criteria, $bindings);
    }

    /**
     * @template T of ModelInterface
     * @param class-string<T> $modelClass
     * @param array<int|string, mixed> $bindings
     * @return T|null
     */
    #[\Override]
    public function findOneModel(string $modelClass, string $criteria = '', array $bindings = []): ?ModelInterface
    {
        $table = $this->getTableName($modelClass);
        /** @phpstan-ignore argument.type */
        $bean = R::findOne($table, $criteria, $bindings);

        if (!$bean instanceof OODBBean) {
            return null;
        }

        return new $modelClass($bean);
    }

    #[\Override]
    public function storeModel(ModelInterface $model): int
    {
        $start = microtime(true);
        $bean = $model->unwrap();
        if ($bean instanceof OODBBean) {
            $id = R::store($bean);
            $duration = (microtime(true) - $start) * 1000.0;
            $this->checkSlowQuery('STORE', $model::class, $duration);
            return (int) $id;
        }

        return 0;
    }

    #[\Override]
    public function trashModel(ModelInterface $model): void
    {
        $bean = $model->unwrap();
        if ($bean instanceof OODBBean) {
            R::trash($bean);
        }
    }

    private function checkSlowQuery(string $action, string $details, float $duration): void
    {
        if ($duration > 100.0 && $this->dispatcher instanceof EventDispatcher) {
            $this->dispatcher->dispatch(new SlowQueryEvent($action, $details, $duration));
        }
    }

    private function getTableName(string $modelClass): string
    {
        $clean = trim($modelClass, '\\');

        // App Components: Components\Blog\Models\Post -> compblogpost
        if (str_starts_with($clean, 'Components\\')) {
            $parts = explode('\\', $clean);
            $compRaw = $parts[1] ?? 'common';
            $component = strtolower((string) preg_replace('/[^a-zA-Z0-9]/', '', $compRaw));
            $endPart = end($parts);
            $modelRaw = is_string($endPart) ? $endPart : '';
            $model = strtolower((string) preg_replace('/[^a-zA-Z0-9]/', '', $modelRaw));

            return "comp{$component}{$model}";
        }

        // Framework Extensions: Safi\Extensions\Auth\Models\User -> authuser
        if (str_starts_with($clean, 'Safi\\Extensions\\')) {
            $parts = explode('\\', $clean);
            $extRaw = $parts[2] ?? 'core';
            $extension = strtolower((string) preg_replace('/[^a-zA-Z0-9]/', '', $extRaw));
            $endPart = end($parts);
            $modelRaw = is_string($endPart) ? $endPart : '';
            $model = strtolower((string) preg_replace('/[^a-zA-Z0-9]/', '', $modelRaw));

            return "{$extension}{$model}";
        }

        // Fallback: Short class name alphanumeric lowercase
        $parts = explode('\\', $clean);
        $endPart = end($parts);
        $modelRaw = is_string($endPart) ? $endPart : '';

        return strtolower((string) preg_replace('/[^a-zA-Z0-9]/', '', $modelRaw));
    }
}
