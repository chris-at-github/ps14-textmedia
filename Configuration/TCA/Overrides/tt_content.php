<?php

declare(strict_types=1);

use Ps14\Foundation\Service\TcaService;

defined('TYPO3') or die();

(static function (): void {
    // -----------------------------------------------------------------------------------------------------------------
    // Text & Media: genau ein Video (assets) mit optionalem Vorschaubild (image), Video ueber oder unter dem Text
    $GLOBALS['TCA']['tt_content']['types']['textmedia']['columnsOverrides']['assets']['config']['maxitems'] = 1;
    $GLOBALS['TCA']['tt_content']['types']['textmedia']['columnsOverrides']['assets']['config']['allowed'] = 'mp4,webm,youtube,vimeo';

    $GLOBALS['TCA']['tt_content']['types']['textmedia']['columnsOverrides']['image']['label'] = 'LLL:EXT:ps14_textmedia/Resources/Private/Language/locallang_tca.xlf:tt_content.textmedia.image';
    $GLOBALS['TCA']['tt_content']['types']['textmedia']['columnsOverrides']['image']['config']['maxitems'] = 1;
    $GLOBALS['TCA']['tt_content']['types']['textmedia']['columnsOverrides']['image']['config']['allowed'] = 'common-image-types';

    $GLOBALS['TCA']['tt_content']['types']['textmedia']['columnsOverrides']['imageorient']['config']['default'] = 0;
    $GLOBALS['TCA']['tt_content']['types']['textmedia']['columnsOverrides']['imageorient']['config']['items'] = [
        [
            'label' => 'LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:imageorient.I.0',
            'value' => 0,
            'icon' => 'content-beside-text-img-above-center',
        ],
        [
            'label' => 'LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:imageorient.I.3',
            'value' => 8,
            'icon' => 'content-beside-text-img-below-center',
        ],
    ];

    // Formular wie die foundation-Elemente; Vorschaubild unter dem Video im Medien-Tab
    $GLOBALS['TCA']['tt_content']['types']['textmedia']['showitem'] = TcaService::getShowitem(
        ['general', 'media', 'appearance', 'language', 'access', 'categories', 'notes', 'extended'],
        [
            'media' => [
                'label' => 'core.form.tabs:media',
                'fields' => 'assets, --linebreak--, image, --linebreak--, imageorient,',
            ],
        ]
    );
})();
