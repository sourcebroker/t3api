<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Fixtures\Service;

use Doctrine\Common\Annotations\AnnotationReader;
use SourceBroker\T3api\Service\SerializerMetadataService;

/**
 * Overrides protected methods with their signatures of t3api 5.0, loading the class fails when they change.
 */
class LegacySerializerMetadataService extends SerializerMetadataService
{
    protected static function getProperties(\ReflectionClass $reflectionClass, AnnotationReader $annotationReader): array
    {
        return parent::getProperties($reflectionClass, $annotationReader);
    }

    protected static function getVirtualProperties(\ReflectionClass $reflectionClass, AnnotationReader $annotationReader): array
    {
        return parent::getVirtualProperties($reflectionClass, $annotationReader);
    }
}
