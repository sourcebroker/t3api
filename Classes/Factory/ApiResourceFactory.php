<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Factory;

use SourceBroker\T3api\Attribute\ApiFilter as ApiFilterAttribute;
use SourceBroker\T3api\Attribute\ApiResource as ApiResourceAttribute;
use SourceBroker\T3api\Domain\Model\ApiFilter;
use SourceBroker\T3api\Domain\Model\ApiResource;
use SourceBroker\T3api\Service\ApiConfigurationReader;
use SourceBroker\T3api\Service\ApiResourceConfigurationValidator;

class ApiResourceFactory
{
    protected ApiConfigurationReader $apiConfigurationReader;

    public function __construct(
        protected readonly ApiResourceConfigurationValidator $apiResourceConfigurationValidator
    ) {
        $this->apiConfigurationReader = new ApiConfigurationReader();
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

    protected function getApiResourceAnnotation(string $fqcn): ?ApiResourceAttribute
    {
        return $this->apiConfigurationReader->getClassConfiguration(
            new \ReflectionClass($fqcn),
            ApiResourceAttribute::class
        );
    }

    protected function addFiltersToApiResource(ApiResource $apiResource): void
    {
        $apiFilterAttributes = $this->apiConfigurationReader->getClassConfigurations(
            new \ReflectionClass($apiResource->getEntity()),
            ApiFilterAttribute::class
        );

        foreach ($apiFilterAttributes as $apiFilterAttribute) {
            foreach (ApiFilter::createFromAnnotations($apiFilterAttribute) as $apiFilter) {
                $apiResource->addFilter($apiFilter);
            }
        }
    }
}
