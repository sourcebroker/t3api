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

    public function __construct(
        ?AnnotationReader $annotationReader = null,
        protected readonly ConfigurationValidator $configurationValidator = new ConfigurationValidator()
    ) {
        $this->annotationReader = $annotationReader ?? new AnnotationReader();
    }

    /**
     * @template T of object
     * @param class-string<T> $name
     * @return T|null
     * @throws \LogicException
     * @throws \InvalidArgumentException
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

        if ($annotation !== null) {
            $this->triggerAnnotationDeprecation([$annotation], $reflectionClass->getName());
        }

        $configuration = $attributes[0] ?? $annotation;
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
        $annotations = $this->filterByName($this->annotationReader->getClassAnnotations($reflectionClass), $name);
        $this->triggerAnnotationDeprecation($annotations, $reflectionClass->getName());

        $configurations = array_merge($this->getAttributes($reflectionClass, $name), $annotations);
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
     * @return object[]
     * @throws \InvalidArgumentException
     */
    public function getMemberConfigurations(\ReflectionProperty|\ReflectionMethod $reflector, array $names): array
    {
        // In order of declaration, as annotations
        $configurations = [];
        foreach ($reflector->getAttributes() as $attribute) {
            foreach ($names as $name) {
                if (is_a($attribute->getName(), $name, true)) {
                    $configurations[] = $attribute->newInstance();
                    break;
                }
            }
        }

        $annotations = $this->filterByNames(
            $reflector instanceof \ReflectionProperty
                ? $this->annotationReader->getPropertyAnnotations($reflector)
                : $this->annotationReader->getMethodAnnotations($reflector),
            $names
        );
        $location = $reflector->getDeclaringClass()->getName()
            . ($reflector instanceof \ReflectionProperty ? '::$' . $reflector->getName() : '::' . $reflector->getName() . '()');
        $this->triggerAnnotationDeprecation($annotations, $location);

        $configurations = array_merge($configurations, $annotations);
        $this->configurationValidator->validate($configurations, $location);

        return $configurations;
    }

    /**
     * `IS_INSTANCEOF` also matches attributes declared with the class name of old `Annotation` namespace.
     */
    protected function getAttributes(\ReflectionClass|\ReflectionProperty|\ReflectionMethod $reflector, string $name): array
    {
        return array_map(
            static fn(\ReflectionAttribute $attribute): object => $attribute->newInstance(),
            $reflector->getAttributes($name, \ReflectionAttribute::IS_INSTANCEOF)
        );
    }

    protected function triggerAnnotationDeprecation(array $annotations, string $location): void
    {
        foreach ($annotations as $annotation) {
            trigger_error(
                sprintf(
                    'Annotation `%s` of `%s` is deprecated and will be removed in t3api 6.0, use it as PHP attribute instead.',
                    get_class($annotation),
                    $location
                ),
                E_USER_DEPRECATED
            );
        }
    }

    protected function filterByName(array $annotations, string $name): array
    {
        return $this->filterByNames($annotations, [$name]);
    }

    protected function filterByNames(array $annotations, array $names): array
    {
        return array_values(array_filter(
            $annotations,
            static function (object $annotation) use ($names): bool {
                foreach ($names as $name) {
                    if ($annotation instanceof $name) {
                        return true;
                    }
                }

                return false;
            }
        ));
    }
}
