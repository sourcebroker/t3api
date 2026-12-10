<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute\Serializer\Type;

use SourceBroker\T3api\Attribute\Constraint\Required;
use SourceBroker\T3api\Attribute\Serializer\ConstructorArgumentsDeprecationTrait;
use SourceBroker\T3api\Serializer\Handler\RecordUriHandler;

/**
 * @Annotation
 * @NamedArgumentConstructor
 * @Target({"PROPERTY", "METHOD"})
 */
#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD)]
class RecordUri implements TypeInterface
{
    use ConstructorArgumentsDeprecationTrait;

    public function __construct(
        #[Required]
        public ?string $identifier = null,
    ) {
        $this->deprecateMissingConstructorArguments(func_num_args());
    }

    public function getParams(): array
    {
        return [$this->identifier];
    }

    public function getName(): string
    {
        return RecordUriHandler::TYPE;
    }
}
