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
use SourceBroker\T3api\Tests\Unit\Fixtures\Attribute\RequiredValueConfiguration;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\ApiResourceAnnotationBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\ApiResourceAttributeBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\AttributeBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\CacheableBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\DoubleConfiguredBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\LegacyNamespaceAttributeBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\PlainBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\RequiredValueBook;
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

    #[Test]
    public function missingRequiredValueOfAnyConfigurationThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'Configuration `' . RequiredValueConfiguration::class . '` of `' . RequiredValueBook::class . '` is invalid: `value` requires a value.'
        );

        (new ApiConfigurationReader())->getClassConfigurations(
            new \ReflectionClass(RequiredValueBook::class),
            RequiredValueConfiguration::class
        );
    }

    #[Test]
    public function annotationsTriggerDeprecation(): void
    {
        $apiConfigurationReader = new ApiConfigurationReader();
        $reflectionClass = new \ReflectionClass(ApiResourceAnnotationBook::class);

        $deprecations = $this->collectDeprecations(static function () use ($apiConfigurationReader, $reflectionClass): void {
            $apiConfigurationReader->getClassConfiguration($reflectionClass, ApiResource::class);
            $apiConfigurationReader->getClassConfigurations($reflectionClass, ApiFilter::class);
            $apiConfigurationReader->getPropertyConfigurations($reflectionClass->getProperty('category'), Cascade::class);
        });

        self::assertCount(5, $deprecations);
        self::assertStringContainsString('`' . ApiResource::class . '` of `' . ApiResourceAnnotationBook::class . '`', $deprecations[0]);
        self::assertStringContainsString('`' . Cascade::class . '` of `' . ApiResourceAnnotationBook::class . '::$category`', $deprecations[4]);
    }

    #[Test]
    public function attributesDoNotTriggerDeprecation(): void
    {
        $apiConfigurationReader = new ApiConfigurationReader();
        $reflectionClass = new \ReflectionClass(ApiResourceAttributeBook::class);

        $deprecations = $this->collectDeprecations(static function () use ($apiConfigurationReader, $reflectionClass): void {
            $apiConfigurationReader->getClassConfiguration($reflectionClass, ApiResource::class);
            $apiConfigurationReader->getClassConfigurations($reflectionClass, ApiFilter::class);
            $apiConfigurationReader->getPropertyConfigurations($reflectionClass->getProperty('category'), Cascade::class);
        });

        self::assertSame([], $deprecations);
    }

    /**
     * @return string[] Deprecations of annotations
     */
    private function collectDeprecations(callable $callback): array
    {
        $deprecations = [];
        set_error_handler(static function (int $errno, string $message) use (&$deprecations): bool {
            // Deprecations of old class names are triggered only on first autoload in the process
            if (str_starts_with($message, 'Annotation `')) {
                $deprecations[] = $message;
            }

            return true;
        }, E_USER_DEPRECATED);

        try {
            $callback();
        } finally {
            restore_error_handler();
        }

        return $deprecations;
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
