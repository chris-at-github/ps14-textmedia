<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

(static function (): void {
    // Video-Optionen je Dateireferenz (Text & Media): Steuerelemente und Endlosschleife
    ExtensionManagementUtility::addTCAcolumns('sys_file_reference', [
        'tx_textmedia_controls' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ps14_textmedia/Resources/Private/Language/locallang_tca.xlf:sys_file_reference.controls',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 0,
            ],
        ],
        'tx_textmedia_loop' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ps14_textmedia/Resources/Private/Language/locallang_tca.xlf:sys_file_reference.loop',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 0,
            ],
        ],
    ]);

    ExtensionManagementUtility::addFieldsToPalette('sys_file_reference', 'videoOverlayPalette', 'tx_textmedia_controls, tx_textmedia_loop', 'after:autoplay');
})();
