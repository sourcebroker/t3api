<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute\ORM;

/**
 * Used as PHP attribute or as annotation. Annotation passes all values as array, with operations in `value`.
 *
 * @Annotation
 * @Target({"PROPERTY"})
 */
#[\Attribute(\Attribute::TARGET_PROPERTY)]
class Cascade
{
    public array $values = [];

    public function __construct(array|string $values = [])
    {
        if (is_string($values)) {
            $this->values = [$values];
        } elseif (array_key_exists('value', $values)) {
            $this->values = (array)$values['value'];
        } else {
            $this->values = array_values($values);
        }
    }
}
