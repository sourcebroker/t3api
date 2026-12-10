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
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\AttributeBook;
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
    public function apiResourceIsNullWithoutConfiguration(): void
    {
        self::assertNull($this->getApiResource(PlainBook::class));
    }

    #[Test]
    public function filtersAreReadInOrderOfDeclaration(): void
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
        self::assertSame([['persist']], $this->getCascadeValues('category'));
    }

    #[Test]
    public function cascadeIsEmptyWithoutConfiguration(): void
    {
        self::assertSame([], $this->getCascadeValues('title'));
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
