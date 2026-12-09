<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Service;

use PHPUnit\Framework\Attributes\Test;
use SourceBroker\T3api\Attribute\ApiFilter;
use SourceBroker\T3api\Attribute\ApiResource;
use SourceBroker\T3api\Attribute\ORM\Cascade;
use SourceBroker\T3api\Filter\OrderFilter;
use SourceBroker\T3api\Filter\SearchFilter;
use SourceBroker\T3api\Service\ApiConfigurationReader;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\ApiResourceAnnotationBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\ApiResourceAttributeBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\AttributeBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\CacheableBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\DoubleConfiguredBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\LegacyNamespaceAttributeBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\PlainBook;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

class ApiConfigurationReaderTest extends UnitTestCase
{
    #[Test]
    public function apiResourceIsReadFromAttribute(): void
    {
        self::assertSame(3600, $this->getApiResource(AttributeBook::class)->getAttributes()['cache']['lifetime']);
    }

    #[Test]
    public function apiResourceIsReadFromAnnotation(): void
    {
        self::assertSame(3600, $this->getApiResource(CacheableBook::class)->getAttributes()['cache']['lifetime']);
    }

    #[Test]
    public function apiResourceIsReadFromAttributeWithClassNameOfAnnotationNamespace(): void
    {
        self::assertSame(60, $this->getApiResource(LegacyNamespaceAttributeBook::class)->getAttributes()['cache']['lifetime']);
    }

    #[Test]
    public function apiResourceIsNullWithoutConfiguration(): void
    {
        self::assertNull($this->getApiResource(PlainBook::class));
    }

    #[Test]
    public function apiResourceDeclaredAsAttributeAndAnnotationThrowsException(): void
    {
        $this->expectException(\LogicException::class);
        $this->expectExceptionCode(1796847443785);

        $this->getApiResource(DoubleConfiguredBook::class);
    }

    #[Test]
    public function filtersAreReadFromAttributesAndAnnotations(): void
    {
        $apiFilters = (new ApiConfigurationReader())->getClassConfigurations(
            new \ReflectionClass(AttributeBook::class),
            ApiFilter::class
        );

        self::assertSame(
            [SearchFilter::class, OrderFilter::class],
            array_map(static fn(ApiFilter $apiFilter): string => $apiFilter->getFilterClass(), $apiFilters)
        );
        self::assertSame(['title' => 'partial'], $apiFilters[0]->getProperties());
        self::assertSame(['title' => ''], $apiFilters[1]->getProperties());
    }

    #[Test]
    public function cascadeIsReadFromAttribute(): void
    {
        self::assertSame([['persist']], $this->getCascadeValues('tag'));
    }

    #[Test]
    public function cascadeIsReadFromAnnotation(): void
    {
        self::assertSame([['persist']], $this->getCascadeValues('category'));
    }

    #[Test]
    public function cascadeIsEmptyWithoutConfiguration(): void
    {
        self::assertSame([], $this->getCascadeValues('title'));
    }

    #[Test]
    public function configurationFromAttributesIsTheSameAsFromAnnotations(): void
    {
        $apiConfigurationReader = new ApiConfigurationReader();
        $annotationClass = new \ReflectionClass(ApiResourceAnnotationBook::class);
        $attributeClass = new \ReflectionClass(ApiResourceAttributeBook::class);

        self::assertEquals(
            $this->getApiResource(ApiResourceAnnotationBook::class),
            $this->getApiResource(ApiResourceAttributeBook::class)
        );
        self::assertEquals(
            $apiConfigurationReader->getClassConfigurations($annotationClass, ApiFilter::class),
            $apiConfigurationReader->getClassConfigurations($attributeClass, ApiFilter::class)
        );
        self::assertEquals(
            $apiConfigurationReader->getPropertyConfigurations($annotationClass->getProperty('category'), Cascade::class),
            $apiConfigurationReader->getPropertyConfigurations($attributeClass->getProperty('category'), Cascade::class)
        );
    }

    private function getApiResource(string $className): ?ApiResource
    {
        return (new ApiConfigurationReader())->getClassConfiguration(
            new \ReflectionClass($className),
            ApiResource::class
        );
    }

    private function getCascadeValues(string $propertyName): array
    {
        $cascades = (new ApiConfigurationReader())->getPropertyConfigurations(
            new \ReflectionProperty(AttributeBook::class, $propertyName),
            Cascade::class
        );

        return array_map(static fn(Cascade $cascade): array => $cascade->values, $cascades);
    }
}
