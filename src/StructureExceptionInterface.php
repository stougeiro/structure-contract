<?php declare(strict_types=1);

namespace STDW\Contract\Structure;

use Throwable;


/**
 * Root marker for every exception thrown by structure implementations
 * (immutable structures and schema validation).
 */
interface StructureExceptionInterface extends Throwable
{ }
