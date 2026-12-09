<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Annotation;

class_alias(\SourceBroker\T3api\Attribute\ApiResource::class, ApiResource::class);

// Declaration for class map generators and IDEs, the class itself is the alias above
if (false) {
    class ApiResource extends \SourceBroker\T3api\Attribute\ApiResource {}
}
