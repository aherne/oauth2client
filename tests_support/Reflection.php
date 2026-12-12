<?php

namespace Test\Lucinda\OAuth2\Support;

/**
 * Reads and replaces private state only for isolated OAuth2 assertions
 */
class Reflection
{
    /**
     * Coordinates get value for the reflection
     *
     * @param object $object API instance retained across the assertions in this
     * test case
     * @param string $property Reflected property whose controlled test value is
     * read or replaced
     * @return mixed Value selected by the supplied key, or the
     * operation-specific fallback
     */
    public static function get(object $object, string $property): mixed
    {
        $reflectionProperty = new \ReflectionProperty($object, $property);
        return $reflectionProperty->getValue($object);
    }

    /**
     * Coordinates set value for the reflection
     *
     * @param object $object API instance retained across the assertions in this
     * test case
     * @param string $property Reflected property whose controlled test value is
     * read or replaced
     * @param mixed $value Controlled value supplied by this test fixture
     * @return void
     */
    public static function set(
        object $object,
        string $property,
        mixed $value
    ): void {
        $reflectionProperty = new \ReflectionProperty($object, $property);
        $reflectionProperty->setValue($object, $value);
    }

    /**
     * Coordinates new instance without constructor for the reflection
     *
     * @param string $className Fully qualified class name selected for
     * reflection or generation
     * @return object Resolved new without constructor produced by this
     * reflection
     */
    public static function newWithoutConstructor(string $className): object
    {
        return (new \ReflectionClass(
            $className
        ))->newInstanceWithoutConstructor();
    }
}
