<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Service;

use SourceBroker\T3api\Attribute\Constraint\ConstraintInterface;

/**
 * Checks constraints (attributes implementing `ConstraintInterface`) of properties of configuration objects.
 * Constructors of configuration classes allow to create them without required values for backward compatibility.
 */
class ConfigurationValidator
{
    /**
     * @param object[] $configurations
     * @throws \InvalidArgumentException
     */
    public function validate(array $configurations, string $location): void
    {
        foreach ($configurations as $configuration) {
            $this->validateConfiguration($configuration, $location);
        }
    }

    /**
     * @throws \InvalidArgumentException
     */
    protected function validateConfiguration(object $configuration, string $location): void
    {
        foreach ((new \ReflectionObject($configuration))->getProperties() as $property) {
            $value = $property->isInitialized($configuration) ? $property->getValue($configuration) : null;

            foreach ($property->getAttributes(ConstraintInterface::class, \ReflectionAttribute::IS_INSTANCEOF) as $attribute) {
                $error = $attribute->newInstance()->validate($value);

                if ($error !== null) {
                    throw new \InvalidArgumentException(
                        sprintf(
                            'Configuration `%s` of `%s` is invalid: `%s` %s.',
                            get_class($configuration),
                            $location,
                            $property->getName(),
                            $error
                        ),
                        1796923629593
                    );
                }
            }
        }
    }
}
