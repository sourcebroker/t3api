<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute\ORM;

#[\Attribute(\Attribute::TARGET_PROPERTY)]
class Cascade
{
    public array $values = [];

    public function __construct(array|string $values = [])
    {
        $this->values = is_string($values) ? [$values] : array_values($values);
    }
}
