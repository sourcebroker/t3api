<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Fixtures\Attribute\Serializer\Type;

use SourceBroker\T3api\Attribute\Serializer\Type\TypeInterface;

#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD)]
class ExampleTypeWithNestedParams implements TypeInterface
{
    public function __construct(
        protected string $value,
        protected array $config = [],
    ) {}

    public function getParams(): array
    {
        return [
            $this->value,
            $this->config,
        ];
    }

    public function getName(): string
    {
        return 'ExampleTypeWithNestedParams';
    }
}
