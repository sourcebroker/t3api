<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Attribute\Serializer;

use SourceBroker\T3api\Attribute\Constraint\Required;

/**
 * @Annotation
 * @NamedArgumentConstructor
 * @Target({"PROPERTY", "METHOD"})
 */
#[\Attribute(\Attribute::TARGET_PROPERTY | \Attribute::TARGET_METHOD)]
class MaxDepth
{
    use ConstructorArgumentsDeprecationTrait;

    public function __construct(
        #[Required]
        public ?int $depth = null,
    ) {
        $this->deprecateMissingConstructorArguments(func_num_args());
    }
}
