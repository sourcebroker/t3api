<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Service;

use SourceBroker\T3api\Attribute\ApiFilter;
use SourceBroker\T3api\Attribute\ApiResource;
use SourceBroker\T3api\Attribute\ORM\Cascade;
use SourceBroker\T3api\Utility\ConfigurationFileUtility;
use Symfony\Component\Yaml\Yaml;

/**
 * Reads API resources configured in `Configuration/T3api/Resources/*.yaml` of loaded extensions.
 */
class ApiYamlConfigurationReader
{
    public const DIRECTORY = 'Configuration/T3api/Resources/';

    protected const KEYS = ['collectionOperations', 'itemOperations', 'attributes', 'filters', 'cascade'];

    protected const FILTER_KEYS = ['filterClass', 'strategy', 'properties', 'arguments'];

    /**
     * Parsed configurations and their files by list of files, shared by all instances
     *
     * @var array<string, array{configurations: array<string, array>, files: array<string, string>}>
     */
    protected static array $parsedFilesByFiles = [];

    /**
     * @param string[]|null $files Files of loaded extensions when not set
     */
    public function __construct(
        protected ?array $files = null,
    ) {}

    /**
     * @return string[]
     */
    public function getClassNames(): array
    {
        return array_keys($this->getConfigurations());
    }

    public function getApiResource(string $className): ?ApiResource
    {
        $configuration = $this->getConfigurations()[$className] ?? null;

        if ($configuration === null) {
            return null;
        }

        return new ApiResource(
            collectionOperations: $configuration['collectionOperations'] ?? [],
            itemOperations: $configuration['itemOperations'] ?? [],
            attributes: $configuration['attributes'] ?? [],
        );
    }

    /**
     * @return ApiFilter[]
     */
    public function getApiFilters(string $className): array
    {
        return array_map(
            static fn(array $filter): ApiFilter => new ApiFilter(
                $filter['filterClass'] ?? '',
                $filter['strategy'] ?? null,
                $filter['properties'] ?? null,
                $filter['arguments'] ?? null,
            ),
            $this->getConfigurations()[$className]['filters'] ?? []
        );
    }

    /**
     * @return Cascade[]
     */
    public function getCascades(string $className, string $propertyName): array
    {
        $cascade = $this->getConfigurations()[$className]['cascade'][$propertyName] ?? null;

        if ($cascade === null) {
            return [];
        }

        return [new Cascade($cascade)];
    }

    /**
     * @return array<string, array>
     */
    protected function getConfigurations(): array
    {
        return $this->getParsedFiles()['configurations'];
    }

    /**
     * @return array{configurations: array<string, array>, files: array<string, string>}
     */
    protected function getParsedFiles(): array
    {
        $files = $this->files ?? ConfigurationFileUtility::getYamlFilesOfLoadedExtensions(self::DIRECTORY);

        return self::$parsedFilesByFiles[implode(',', $files)] ??= $this->parseFiles($files);
    }

    /**
     * @param string[] $files
     * @return array{configurations: array<string, array>, files: array<string, string>}
     * @throws \InvalidArgumentException
     */
    protected function parseFiles(array $files): array
    {
        $configurations = [];
        $filesByClassName = [];

        foreach ($files as $file) {
            $resources = Yaml::parseFile($file) ?? [];

            if (!is_array($resources)) {
                throw new \InvalidArgumentException(
                    sprintf('File `%s` has to contain API resources by class name.', $file),
                    1796851652052
                );
            }

            foreach ($resources as $className => $configuration) {
                $className = ltrim((string)$className, '\\');

                if (isset($filesByClassName[$className])) {
                    throw new \InvalidArgumentException(
                        sprintf(
                            'API resource `%s` is configured in `%s` and `%s`. Configure it only once.',
                            $className,
                            $filesByClassName[$className],
                            $file
                        ),
                        1796851652086
                    );
                }

                $this->validateKeys($configuration ?? [], $className, $file);
                $configurations[$className] = $configuration ?? [];
                $filesByClassName[$className] = $file;
            }
        }

        return ['configurations' => $configurations, 'files' => $filesByClassName];
    }

    /**
     * @throws \InvalidArgumentException
     */
    protected function validateKeys(mixed $configuration, string $className, string $file): void
    {
        if (!is_array($configuration)) {
            throw new \InvalidArgumentException(
                sprintf('Configuration of API resource `%s` in `%s` has to be an array.', $className, $file),
                1796851652116
            );
        }

        $unknownKeys = [array_diff(array_keys($configuration), self::KEYS)];
        foreach ($configuration['filters'] ?? [] as $filter) {
            $unknownKeys[] = array_diff(array_keys((array)$filter), self::FILTER_KEYS);
        }
        $unknownKeys = array_merge(...$unknownKeys);

        if ($unknownKeys !== []) {
            throw new \InvalidArgumentException(
                sprintf(
                    'Configuration of API resource `%s` in `%s` contains unknown keys: `%s`.',
                    $className,
                    $file,
                    implode('`, `', $unknownKeys)
                ),
                1796851652149
            );
        }
    }
}
