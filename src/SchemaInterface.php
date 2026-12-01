<?php declare(strict_types=1);

namespace STDW\Contract\Structure;


interface SchemaInterface
{
    /**
     * Validates the payload against the expected structure.
     *
     * Returns true when the payload matches, false otherwise. When the schema
     * definition itself is malformed, implementations throw a
     * StructureExceptionInterface.
     *
     * @param array<int|string, mixed> $data
     * @param null|string &$error Receives the failure message, when any.
     * @return bool
     * @throws StructureExceptionInterface
     */
    public function validate(array $data, ?string &$error = null): bool;
}
