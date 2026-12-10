<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Service;

/**
 * Reads t3api configuration declared as PHP attributes.
 */
class ApiConfigurationReader
{
    public function __construct(
        protected readonly ConfigurationValidator $configurationValidator = new ConfigurationValidator()
    ) {}

    /**
     * @template T of object
     * @param class-string<T> $name
     * @return T|null
     * @throws \InvalidArgumentException
     */
    public function getClassConfiguration(\ReflectionClass $reflectionClass, string $name): ?object
    {
        $configuration = $this->getAttributes($reflectionClass, $name)[0] ?? null;
        if ($configuration !== null) {
            $this->configurationValidator->validate([$configuration], $reflectionClass->getName());
        }

        return $configuration;
    }

    /**
     * @template T of object
     * @param class-string<T> $name
     * @return T[]
     * @throws \InvalidArgumentException
     */
    public function getClassConfigurations(\ReflectionClass $reflectionClass, string $name): array
    {
        $configurations = $this->getAttributes($reflectionClass, $name);
        $this->configurationValidator->validate($configurations, $reflectionClass->getName());

        return $configurations;
    }

    /**
     * @template T of object
     * @param class-string<T> $name
     * @return T[]
     */
    public function getPropertyConfigurations(\ReflectionProperty $reflectionProperty, string $name): array
    {
        return $this->getMemberConfigurations($reflectionProperty, [$name]);
    }

    /**
     * @param class-string[] $names
     * @return object[] In order of declaration
     * @throws \InvalidArgumentException
     */
    public function getMemberConfigurations(\ReflectionProperty|\ReflectionMethod $reflector, array $names): array
    {
        $configurations = [];
        foreach ($reflector->getAttributes() as $attribute) {
            foreach ($names as $name) {
                if (is_a($attribute->getName(), $name, true)) {
                    $configurations[] = $attribute->newInstance();
                    break;
                }
            }
        }

        $this->configurationValidator->validate(
            $configurations,
            $reflector->getDeclaringClass()->getName()
                . ($reflector instanceof \ReflectionProperty ? '::$' . $reflector->getName() : '::' . $reflector->getName() . '()')
        );

        return $configurations;
    }

    protected function getAttributes(\ReflectionClass $reflectionClass, string $name): array
    {
        return array_map(
            static fn(\ReflectionAttribute $attribute): object => $attribute->newInstance(),
            $reflectionClass->getAttributes($name, \ReflectionAttribute::IS_INSTANCEOF)
        );
    }
}
