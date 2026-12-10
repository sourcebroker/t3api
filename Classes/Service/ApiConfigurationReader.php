<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Service;

/**
 * Reads t3api configuration declared as PHP attributes.
 */
class ApiConfigurationReader
{
    /**
     * @template T of object
     * @param class-string<T> $name
     * @return T|null
     * @throws \InvalidArgumentException
     */
    public function getClassConfiguration(\ReflectionClass $reflectionClass, string $name): ?object
    {
        return $this->getClassConfigurations($reflectionClass, $name)[0] ?? null;
    }

    /**
     * @template T of object
     * @param class-string<T> $name
     * @return T[]
     * @throws \InvalidArgumentException
     */
    public function getClassConfigurations(\ReflectionClass $reflectionClass, string $name): array
    {
        return array_map(
            fn(\ReflectionAttribute $attribute): object => $this->createConfiguration($attribute, $reflectionClass->getName()),
            $reflectionClass->getAttributes($name, \ReflectionAttribute::IS_INSTANCEOF)
        );
    }

    /**
     * @template T of object
     * @param class-string<T> $name
     * @return T[]
     * @throws \InvalidArgumentException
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
        $location = $reflector->getDeclaringClass()->getName()
            . ($reflector instanceof \ReflectionProperty ? '::$' . $reflector->getName() : '::' . $reflector->getName() . '()');

        $configurations = [];
        foreach ($reflector->getAttributes() as $attribute) {
            foreach ($names as $name) {
                if (is_a($attribute->getName(), $name, true)) {
                    $configurations[] = $this->createConfiguration($attribute, $location);
                    break;
                }
            }
        }

        return $configurations;
    }

    /**
     * @throws \InvalidArgumentException
     */
    protected function createConfiguration(\ReflectionAttribute $attribute, string $location): object
    {
        try {
            return $attribute->newInstance();
        } catch (\Error|\InvalidArgumentException $exception) {
            throw new \InvalidArgumentException(
                sprintf(
                    'Attribute `%s` of `%s` is invalid: %s',
                    $attribute->getName(),
                    $location,
                    $exception->getMessage()
                ),
                1797010427315,
                $exception
            );
        }
    }
}
