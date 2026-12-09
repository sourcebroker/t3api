<?php

declare(strict_types=1);

namespace SourceBroker\T3api\Utility;

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

class ConfigurationFileUtility
{
    /**
     * @return string[] YAML files of given directory in all loaded extensions, e.g. `Configuration/T3api/Resources/`
     */
    public static function getYamlFilesOfLoadedExtensions(string $directory): array
    {
        $filesByExtension = [];

        foreach (ExtensionManagementUtility::getLoadedExtensionListArray() as $extKey) {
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
