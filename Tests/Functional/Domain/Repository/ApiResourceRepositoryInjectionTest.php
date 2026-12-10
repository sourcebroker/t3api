<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Functional\Domain\Repository;

use PHPUnit\Framework\Attributes\Test;
use SourceBroker\T3api\Domain\Repository\ApiResourceRepository;
use SourceBroker\T3api\Factory\ApiResourceFactory;
use SourceBroker\T3api\Service\ApiConfigurationReader;
use SourceBroker\T3api\Service\ApiYamlConfigurationReader;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Default values of constructor arguments are only for code creating the classes with arguments of previous version.
 */
class ApiResourceRepositoryInjectionTest extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = ['typo3conf/ext/t3api'];

    #[Test]
    public function readersAreInjectedByDependencyInjection(): void
    {
        $apiResourceRepository = $this->get(ApiResourceRepository::class);
        $apiResourceFactory = $this->getPropertyValue($apiResourceRepository, 'apiResourceFactory');

        self::assertSame($this->get(ApiResourceFactory::class), $apiResourceFactory);
        self::assertSame(
            $this->get(ApiYamlConfigurationReader::class),
            $this->getPropertyValue($apiResourceRepository, 'apiYamlConfigurationReader')
        );
        self::assertSame(
            $this->get(ApiYamlConfigurationReader::class),
            $this->getPropertyValue($apiResourceFactory, 'apiYamlConfigurationReader')
        );
        self::assertSame(
            $this->get(ApiConfigurationReader::class),
            $this->getPropertyValue($apiResourceFactory, 'apiConfigurationReader')
        );
    }

    private function getPropertyValue(object $object, string $propertyName): mixed
    {
        return (new \ReflectionProperty($object, $propertyName))->getValue($object);
    }
}
