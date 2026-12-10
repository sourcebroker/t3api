<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Unit\Service;

use PHPUnit\Framework\Attributes\Test;
use SourceBroker\T3api\Attribute\ApiFilter;
use SourceBroker\T3api\Attribute\ApiResource;
use SourceBroker\T3api\Attribute\ORM\Cascade;
use SourceBroker\T3api\Service\ApiConfigurationReader;
use SourceBroker\T3api\Service\ApiYamlConfigurationReader;
use SourceBroker\T3api\Service\ConfigurationValidator;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\ApiResourceAttributeBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\CacheableBook;
use SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\PlainBook;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

class ApiYamlConfigurationReaderTest extends UnitTestCase
{
    private const YAML_BOOK = 'SourceBroker\T3api\Tests\Unit\Fixtures\Domain\Model\ApiResourceYamlBook';

    #[Test]
    public function configurationFromYamlIsTheSameAsFromAttributes(): void
    {
        $apiYamlConfigurationReader = $this->createReader('equivalent.yaml');
        $apiConfigurationReader = new ApiConfigurationReader();
        $attributeClass = new \ReflectionClass(ApiResourceAttributeBook::class);

        self::assertEquals(
            $apiConfigurationReader->getClassConfiguration($attributeClass, ApiResource::class),
            $apiYamlConfigurationReader->getApiResource(self::YAML_BOOK)
        );
        self::assertEquals(
            $apiConfigurationReader->getClassConfigurations($attributeClass, ApiFilter::class),
            $apiYamlConfigurationReader->getApiFilters(self::YAML_BOOK)
        );
        self::assertEquals(
            $apiConfigurationReader->getPropertyConfigurations($attributeClass->getProperty('category'), Cascade::class),
            $apiYamlConfigurationReader->getCascades(self::YAML_BOOK, 'category')
        );
    }

    #[Test]
    public function classNamesOfAllFilesAreReturned(): void
    {
        self::assertSame(
            [self::YAML_BOOK, PlainBook::class, CacheableBook::class],
            $this->createReader('equivalent.yaml', 'books.yaml')->getClassNames()
        );
    }

    #[Test]
    public function classWithoutConfigurationHasNoApiResource(): void
    {
        $apiYamlConfigurationReader = $this->createReader('books.yaml');

        self::assertNull($apiYamlConfigurationReader->getApiResource(ApiResourceAttributeBook::class));
        self::assertSame([], $apiYamlConfigurationReader->getApiFilters(ApiResourceAttributeBook::class));
        self::assertSame([], $apiYamlConfigurationReader->getCascades(PlainBook::class, 'title'));
    }

    #[Test]
    public function apiResourceConfiguredInTwoFilesThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionCode(1796851652086);

        $this->createReader('books.yaml', 'duplicate.yaml')->getClassNames();
    }

    #[Test]
    public function fileWithoutApiResourcesThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionCode(1796851652052);

        $this->createReader('not_array.yaml')->getClassNames();
    }

    #[Test]
    public function unknownKeyThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionCode(1796851652149);

        $this->createReader('unknown_key.yaml')->getClassNames();
    }

    #[Test]
    public function configurationIsValidatedWithLocationInYamlFile(): void
    {
        $file = __DIR__ . '/../Fixtures/Yaml/equivalent.yaml';
        $locations = [];
        $configurationValidator = $this->createMock(ConfigurationValidator::class);
        $configurationValidator->expects(self::exactly(3))
            ->method('validate')
            ->willReturnCallback(static function (array $configurations, string $location) use (&$locations): void {
                $locations[] = get_class($configurations[0]) . ': ' . $location;
            });
        $apiYamlConfigurationReader = new ApiYamlConfigurationReader([$file], $configurationValidator);

        $apiYamlConfigurationReader->getApiResource(self::YAML_BOOK);
        $apiYamlConfigurationReader->getApiFilters(self::YAML_BOOK);
        $apiYamlConfigurationReader->getCascades(self::YAML_BOOK, 'category');

        self::assertSame(
            [
                ApiResource::class . ': ' . $file . ' (' . self::YAML_BOOK . ')',
                ApiFilter::class . ': ' . $file . ' (' . self::YAML_BOOK . ')',
                Cascade::class . ': ' . $file . ' (' . self::YAML_BOOK . ') cascade of `category`',
            ],
            $locations
        );
    }

    private function createReader(string ...$files): ApiYamlConfigurationReader
    {
        return new ApiYamlConfigurationReader(
            array_map(static fn(string $file): string => __DIR__ . '/../Fixtures/Yaml/' . $file, $files)
        );
    }
}
