<?php declare(strict_types=1);
/**
 * This file is part of the TelegramBotManager package.
 *
 * (c) Armando Lüscher <armando@noplanman.ch>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace TelegramBot\TelegramBotManager\Tests;

use ReflectionException;
use ReflectionObject;
use ReflectionProperty;

class TestHelpers
{
    /**
     * Set the value of a private/protected property of an object.
     *
     * @param object $object Object that contains the property.
     * @param string $property Name of the property who's value we want to set.
     * @param mixed $value The value to set to the property.
     * @throws ReflectionException
     */
    public static function setObjectProperty(object $object, string $property, mixed $value): void
    {
        $ref_object   = new ReflectionObject($object);
        $ref_property = $ref_object->getProperty($property);
        $ref_property->setValue($object, $value);
    }

    /**
     * Set the value of a private/protected static property of a class.
     *
     * @param string $class    Class that contains the static property.
     * @param string $property Name of the property who's value we want to set.
     * @param mixed  $value    The value to set to the property.
     *
     * @throws ReflectionException
     */
    public static function setStaticProperty(string $class, string $property, mixed $value): void
    {
        $ref_property = new ReflectionProperty($class, $property);
        $ref_property->setValue(null, $value);
    }

    /**
     * Call a private/protected method with certain arguments.
     *
     * @param object $object Object to call method on.
     * @param string $method Name of the method to call.
     * @param array $args Parameters to pass to method.
     * @throws ReflectionException
     */
    public static function callObjectMethod(object $object, string $method, array $args = []): void
    {
        $ref_object = new ReflectionObject($object);
        $ref_method = $ref_object->getMethod($method);
        $ref_method->invokeArgs($object, $args);
    }
}
