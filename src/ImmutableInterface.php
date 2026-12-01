<?php declare(strict_types=1);

namespace STDW\Contract\Structure;

use ArrayAccess;
use IteratorAggregate;


/**
 * @extends ArrayAccess<int|string, mixed>
 * @extends IteratorAggregate<int|string, mixed>
 */
interface ImmutableInterface extends ArrayAccess, IteratorAggregate
{
    /**
     * @param array<int|string, mixed> $array
     * @return static
     * @throws StructureExceptionInterface
     */
    public static function fromArray(array $array): static;

    /**
     * Whether the key exists, even when its value is null.
     *
     * @param int|string $key
     * @return bool
     */
    public function has(int|string $key): bool;

    /**
     * @param int|string $key
     * @return mixed
     * @throws StructureExceptionInterface
     */
    public function __get(int|string $key): mixed;

    /**
     * @param int|string $key
     * @param mixed $value
     * @return void
     * @throws StructureExceptionInterface
     */
    public function __set(int|string $key, mixed $value): void;

    /**
     * @param int|string $key
     * @return bool
     */
    public function __isset(int|string $key): bool;

    /**
     * @param int|string $key
     * @return void
     * @throws StructureExceptionInterface
     */
    public function __unset(int|string $key): void;

    /**
     * @return array<int|string, mixed>
     */
    public function toArray(): array;
}
