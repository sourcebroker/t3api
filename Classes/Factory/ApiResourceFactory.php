<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Factory;

use Doctrine\Common\Annotations\AnnotationReader;
use SourceBroker\T3api\Attribute\ApiFilter as ApiFilterAttribute;
use SourceBroker\T3api\Attribute\ApiResource as ApiResourceAttribute;
use SourceBroker\T3api\Domain\Model\ApiFilter;
use SourceBroker\T3api\Domain\Model\ApiResource;
use SourceBroker\T3api\Service\ApiConfigurationReader;
use SourceBroker\T3api\Service\ApiResourceConfigurationValidator;
use SourceBroker\T3api\Service\ApiYamlConfigurationReader;

class ApiResourceFactory
{
    /**
     * @deprecated Not used anymore, kept for classes extending the factory, will be removed in t3api 6.0
     */
    protected AnnotationReader $annotationReader;

    public function __construct(
        protected readonly ApiResourceConfigurationValidator $apiResourceConfigurationValidator,
        protected readonly ApiYamlConfigurationReader $apiYamlConfigurationReader = new ApiYamlConfigurationReader(),
        protected readonly ApiConfigurationReader $apiConfigurationReader = new ApiConfigurationReader()
    ) {
        $this->annotationReader = new AnnotationReader();
    }

    public function createApiResourceFromFqcn(string $fqcn): ?ApiResource
    {
        $apiResourceAttribute = $this->getApiResourceAnnotation($fqcn);

        if ($apiResourceAttribute === null) {
            return null;
        }

        $apiResource = new ApiResource($fqcn, $apiResourceAttribute);

        $this->addFiltersToApiResource($apiResource);

        $this->apiResourceConfigurationValidator->validate($apiResource);

        return $apiResource;
    }

    /**
     * @throws \LogicException
     */
    protected function getApiResourceAnnotation(string $fqcn): ?ApiResourceAttribute
    {
        $apiResourceAttribute = $this->apiConfigurationReader->getClassConfiguration(
            new \ReflectionClass($fqcn),
            ApiResourceAttribute::class
        );
        $yamlApiResource = $this->apiYamlConfigurationReader->getApiResource($fqcn);

        if ($apiResourceAttribute !== null && $yamlApiResource !== null) {
            throw new \LogicException(
                sprintf(
                    'Class `%s` declares `%s` in the class and in YAML configuration. Use only one of them.',
                    $fqcn,
                    ApiResourceAttribute::class
                ),
                1796851665250
            );
        }

        return $apiResourceAttribute ?? $yamlApiResource;
    }

    protected function addFiltersToApiResource(ApiResource $apiResource): void
    {
        $apiFilterAttributes = array_merge(
            $this->apiConfigurationReader->getClassConfigurations(
                new \ReflectionClass($apiResource->getEntity()),
                ApiFilterAttribute::class
            ),
            $this->apiYamlConfigurationReader->getApiFilters($apiResource->getEntity())
        );

        foreach ($apiFilterAttributes as $apiFilterAttribute) {
            foreach (ApiFilter::createFromAnnotations($apiFilterAttribute) as $apiFilter) {
                $apiResource->addFilter($apiFilter);
            }
        }
    }
}
