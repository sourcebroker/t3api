<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Service;

use SourceBroker\T3api\Attribute\ORM\Cascade;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class PropertyInfoService
{
    /**
     * @throws \RuntimeException
     */
    public static function allowsCascadePersistence(string $className, string $propertyName): bool
    {
        try {
            $reflectionClass = new \ReflectionClass($className);
            $propertyReflection = $reflectionClass->getProperty($propertyName);
            $cascades = array_merge(
                (new ApiConfigurationReader())->getPropertyConfigurations($propertyReflection, Cascade::class),
                GeneralUtility::makeInstance(ApiYamlConfigurationReader::class)->getCascades($className, $propertyName)
            );

            foreach ($cascades as $cascade) {
                if (in_array('persist', $cascade->values, true)) {
                    return true;
                }
            }
        } catch (\Exception $exception) {
            throw new \RuntimeException(
                'It was not possible to check if property allows cascade persistence due to exception',
                1584949881062,
                $exception
            );
        }

        return false;
    }
}
