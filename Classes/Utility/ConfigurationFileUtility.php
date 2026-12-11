<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Utility;

use TYPO3\CMS\Core\Core\Environment;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

class ConfigurationFileUtility
{
    /**
     * @var array<string, string[]>
     */
    protected static array $filesByCacheIdentifier = [];

    /**
     * @return string[] YAML files of given directory in all loaded extensions, e.g. `Configuration/T3api/Resources/`
     */
    public static function getYamlFilesOfLoadedExtensions(string $directory): array
    {
        $extKeys = ExtensionManagementUtility::getLoadedExtensionListArray();
        // Project path and loaded extensions differ between functional test instances in one PHP process
        $cacheIdentifier = Environment::getProjectPath() . '|' . $directory . '|' . implode(',', $extKeys);

        return self::$filesByCacheIdentifier[$cacheIdentifier] ??= self::findYamlFiles($directory, $extKeys);
    }

    /**
     * @param string[] $extKeys
     * @return string[]
     */
    protected static function findYamlFiles(string $directory, array $extKeys): array
    {
        $filesByExtension = [];

        foreach ($extKeys as $extKey) {
            $path = ExtensionManagementUtility::extPath($extKey) . rtrim($directory, '/') . '/';

            if (!is_dir($path)) {
                continue;
            }

            $extensionFiles = array_merge(glob($path . '*.yaml') ?: [], glob($path . '*.yml') ?: []);
            sort($extensionFiles);
            $filesByExtension[] = $extensionFiles;
        }

        return array_merge(...$filesByExtension);
    }
}
