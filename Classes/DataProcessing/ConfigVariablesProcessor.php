<?php
declare(strict_types=1);
namespace T3SBS\T3sbPackage\DataProcessing;

use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

/**
 * Config Variables Processor
 *
 */
class ConfigVariablesProcessor implements DataProcessorInterface
{
    public function process(
        ContentObjectRenderer $cObj,
        array $contentObjectConfiguration,
        array $processorConfiguration,
        array $processedData
    ) {
 

#\TYPO3\CMS\Extbase\Utility\DebuggerUtility::var_dump($processedData, 'ConfigVariablesProcessor');

        return $processedData;
    }
}
