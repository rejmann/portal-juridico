<?php

namespace Tests\Helpers;

use ReflectionClass;

trait SetDataTrait
{
    /**
     * @template T of object
     * @param T $object
     * @param array<string,mixed> $properties
     * @return T
     */
    private static function hydrateObject(
        object $object,
        array $properties,
    ): object {
        $reflection = new ReflectionClass(objectOrClass: $object);

        foreach ($properties as $name => $value) {
            $reflection
                ->getProperty($name)
                ->setValue($object, $value);
        }

        return $object;
    }
}
