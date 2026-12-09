<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Tests\Functional\Domain\Repository;

use PHPUnit\Framework\Attributes\Test;
use SourceBroker\T3api\Domain\Repository\ApiResourceRepository;
use SourceBroker\T3api\Factory\ApiResourceFactory;
use SourceBroker\T3api\Service\ApiYamlConfigurationReader;
use SourceBroker\T3api\Service\ReflectionService;
use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * TODO: rework to the fixture-extension approach established by ResponseCacheDispatcherTest -
 * load a dedicated test extension from Tests/Functional/Fixtures/Extensions/ via
 * $testExtensionsToLoad and assert against the domain models it provides, instead of mocking
 * every collaborator and invoking a protected method via reflection only to assert an empty
 * result on a bare install. Follow that pattern for any new functional test.
 */
class ApiResourceRepositoryTest extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = ['typo3conf/ext/t3api'];
    protected CacheManager $cacheManager;
    protected ApiResourceFactory $apiResourceFactory;
    protected ReflectionService $reflectionService;

    public function setUp(): void
    {
        parent::setUp();
        $this->cacheManager = $this->getMockBuilder(CacheManager::class)->disableOriginalConstructor()->getMock();
        $this->reflectionService = $this->getMockBuilder(ReflectionService::class)->disableOriginalConstructor()->getMock();
        $this->apiResourceFactory = $this->getMockBuilder(ApiResourceFactory::class)->disableOriginalConstructor()->getMock();
    }

    /**
     * @test
     *
     * @throws \ReflectionException
     */
    #[Test]
    public function getAllDomainModelsReturnsAllClasses(): void
    {
        $apiResourceRepository = new ApiResourceRepository(
            $this->cacheManager,
            $this->reflectionService,
            $this->apiResourceFactory,
            new ApiYamlConfigurationReader([])
        );

        // iterator_to_arrays converts the Generator object to an array because Generator can not be serialized
        self::assertEquals(
            [],
            iterator_to_array(self::callProtectedMethod('getAllDomainModels', [], $apiResourceRepository))
        );
    }

    /**
     * @return mixed
     * @throws \ReflectionException
     */
    protected static function callProtectedMethod(string $methodName, array $arguments = [], ?object $object = null)
    {
        $serializerMetadataServiceReflection = new \ReflectionClass(ApiResourceRepository::class);
        $method = $serializerMetadataServiceReflection->getMethod($methodName);

        return $method->invokeArgs($object ? $object : null, $arguments);
    }
}
