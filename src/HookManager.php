<?php
declare(strict_types=1);

namespace Gateshard\SDK;

/**
 * Runtime implementation is provided by the Gateshard host application.
 */
final class HookManager
{
    public function on(string $event, callable $callback): void {}

    public function dispatch(string $event, mixed ...$args): void {}

    public function addFilter(string $hook, callable $callback): void {}

    public function applyFilters(string $hook, mixed $value, mixed ...$args): mixed
    {
        return $value;
    }
}