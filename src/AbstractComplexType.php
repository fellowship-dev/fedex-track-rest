<?php

namespace EonFoundry\FedEx;

/**
 * Base of the request and reply objects.
 *
 * It behaves like the class of the same name in jeremy-dunn/php-fedex-api-wrapper:
 * reading an unset object property creates it, so nested properties can be set in one line,
 * and unknown properties are ignored.
 */
abstract class AbstractComplexType
{
    /**
     * Property name => class name, class name followed by [] for a list,
     * string[] for a list of values, or an empty string for a plain value.
     */
    const FIELDS = [];

    /** @var array */
    protected $values = [];

    public function __construct(?array $options = null)
    {
        foreach ((array) $options as $name => $value) {
            $this->__set($name, $value);
        }
    }

    /**
     * @param string $name
     * @param mixed  $value
     */
    public function __set($name, $value)
    {
        $name = ucfirst((string) $name);
        if (!isset(static::FIELDS[$name])) {
            return;
        }
        $type = static::FIELDS[$name];
        if (self::isList($type)) {
            if ($value !== null && !is_array($value)) {
                $value = [$value];
            }
        } elseif ($type !== '' && $value !== null) {
            $class = self::className($type);
            if (!$value instanceof $class) {
                throw new \TypeError(static::class . '::$' . $name . ' must be an instance of ' . $class);
            }
        }
        $this->values[$name] = $value;
    }

    /**
     * @param string $name
     * @return mixed
     */
    public function &__get($name)
    {
        if (!isset($this->values[$name]) && isset(static::FIELDS[$name])) {
            $type = static::FIELDS[$name];
            if ($type !== '' && !self::isList($type)) {
                $class = self::className($type);
                $this->values[$name] = new $class();
            }
        }
        if (isset($this->values[$name])) {
            return $this->values[$name];
        }
        $nothing = null;

        return $nothing;
    }

    /**
     * As in the old library, always true for a property that holds an object.
     *
     * @param string $name
     */
    public function __isset($name): bool
    {
        return $this->__get($name) !== null;
    }

    /**
     * Fluent setters: setPackageIdentifier($value) and so on.
     *
     * @param string $method
     * @param array  $arguments
     * @return $this
     */
    public function __call($method, $arguments)
    {
        $name = ucfirst(substr($method, 3));
        if (stripos($method, 'set') !== 0 || !isset(static::FIELDS[$name]) || count($arguments) !== 1) {
            throw new \BadMethodCallException('Unknown method ' . static::class . '::' . $method . '()');
        }
        $this->__set($name, $arguments[0]);

        return $this;
    }

    /**
     * @param bool $renderTopKey
     */
    public function toArray($renderTopKey = false): array
    {
        $array = self::convertToArray($this->values);
        if (!$renderTopKey) {
            return $array;
        }

        return [substr((string) strrchr(static::class, '\\'), 1) => $array];
    }

    /**
     * Fills this object from a reply in the shape \SoapClient returns,
     * where a list with one entry is that entry itself.
     */
    public function populateFromStdClass(\stdClass $source)
    {
        foreach (get_object_vars($source) as $name => $value) {
            if ($value === null || !isset(static::FIELDS[$name])) {
                continue;
            }
            $type = static::FIELDS[$name];
            if ($type === '' || $type === 'string[]') {
                $this->__set($name, $value);
            } elseif (self::isList($type)) {
                $list = [];
                foreach (is_array($value) ? $value : [$value] as $entry) {
                    $list[] = self::populated(substr($type, 0, -2), $entry);
                }
                $this->__set($name, $list);
            } else {
                $this->__set($name, self::populated($type, $value));
            }
        }
    }

    private static function populated(string $type, \stdClass $source): self
    {
        $class = self::className($type);
        $object = new $class();
        $object->populateFromStdClass($source);

        return $object;
    }

    private static function convertToArray(array $values): array
    {
        $array = [];
        foreach ($values as $name => $value) {
            if ($value instanceof self) {
                $array[$name] = $value->toArray();
            } elseif (is_array($value)) {
                $array[$name] = self::convertToArray($value);
            } else {
                $array[$name] = (string) $value;
            }
        }

        return $array;
    }

    private static function isList(string $type): bool
    {
        return substr($type, -2) === '[]';
    }

    private static function className(string $type): string
    {
        return __NAMESPACE__ . '\\TrackService\\ComplexType\\' . $type;
    }
}
