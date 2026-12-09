<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Service;

use Doctrine\Common\Annotations\AnnotationReader;

/**
 * Reads t3api configuration declared as PHP attributes and as annotations.
 */
class ApiConfigurationReader
{
    protected AnnotationReader $annotationReader;

    public function __construct()
    {
        $this->annotationReader = new AnnotationReader();
    }

    /**
     * @template T of object
     * @param class-string<T> $name
     * @return T|null
     * @throws \LogicException
     */
    public function getClassConfiguration(\ReflectionClass $reflectionClass, string $name): ?object
    {
        $attributes = $this->getAttributes($reflectionClass, $name);
        $annotation = $this->annotationReader->getClassAnnotation($reflectionClass, $name);

        if ($attributes !== [] && $annotation !== null) {
            throw new \LogicException(
                sprintf(
                    'Class `%s` declares `%s` both as attribute and as annotation. Use only one of them.',
                    $reflectionClass->getName(),
                    $name
                ),
                1796847443785
            );
        }

        return $attributes[0] ?? $annotation;
    }

    /**
     * @template T of object
     * @param class-string<T> $name
     * @return T[]
     */
    public function getClassConfigurations(\ReflectionClass $reflectionClass, string $name): array
    {
        return array_merge(
            $this->getAttributes($reflectionClass, $name),
            $this->filterByName($this->annotationReader->getClassAnnotations($reflectionClass), $name)
        );
    }

    /**
     * @template T of object
     * @param class-string<T> $name
     * @return T[]
     */
    public function getPropertyConfigurations(\ReflectionProperty $reflectionProperty, string $name): array
    {
        return array_merge(
            $this->getAttributes($reflectionProperty, $name),
            $this->filterByName($this->annotationReader->getPropertyAnnotations($reflectionProperty), $name)
        );
    }

    /**
     * `IS_INSTANCEOF` also matches attributes declared with the class name of old `Annotation` namespace.
     */
    protected function getAttributes(\ReflectionClass|\ReflectionProperty $reflector, string $name): array
    {
        return array_map(
            static fn(\ReflectionAttribute $attribute): object => $attribute->newInstance(),
            $reflector->getAttributes($name, \ReflectionAttribute::IS_INSTANCEOF)
        );
    }

    protected function filterByName(array $annotations, string $name): array
    {
        return array_values(array_filter($annotations, static fn(object $annotation): bool => $annotation instanceof $name));
    }
}
