<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Fixtures\Factory;

use Doctrine\Common\Annotations\AnnotationReader;
use SourceBroker\T3api\Factory\ApiResourceFactory;

/**
 * Uses protected property of t3api 5.0.
 */
class LegacyApiResourceFactory extends ApiResourceFactory
{
    public function getAnnotationReader(): AnnotationReader
    {
        return $this->annotationReader;
    }
}
