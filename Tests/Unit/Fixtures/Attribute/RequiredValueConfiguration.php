<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Fixtures\Attribute;

use SourceBroker\T3api\Attribute\Constraint\Required;

#[\Attribute(\Attribute::TARGET_CLASS)]
class RequiredValueConfiguration
{
    public function __construct(
        #[Required]
        public ?string $value = null,
        #[NotBlank]
        public ?string $optionalValue = null,
    ) {}
}
