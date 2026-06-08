<?php

declare(strict_types=1);

$llPath = 'LLL:EXT:ms_team/Resources/Private/Language/locallang_db.xlf';
$table = 'tx_msteam_domain_model_member';

return [
    'ctrl' => [
        'title' => $llPath . ':' . $table,
        'label' => 'last_name',
        'label_alt' => 'first_name',
        'label_alt_force' => true,
        'sortby' => 'sorting',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
        ],
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'searchFields' => 'first_name,last_name,position,email',
        'iconfile' => 'EXT:ms_team/Resources/Public/Icons/Member.svg',
    ],
    'columns' => [
        'hidden' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.visible',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'items' => [
                    ['label' => '', 'invertStateDisplay' => true],
                ],
            ],
        ],
        'first_name' => [
            'label' => $llPath . ':' . $table . '.first_name',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'max' => 255,
                'eval' => 'trim',
                'required' => true,
            ],
        ],
        'last_name' => [
            'label' => $llPath . ':' . $table . '.last_name',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'max' => 255,
                'eval' => 'trim',
                'required' => true,
            ],
        ],
        'position' => [
            'label' => $llPath . ':' . $table . '.position',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'max' => 255,
                'eval' => 'trim',
            ],
        ],
        'about' => [
            'label' => $llPath . ':' . $table . '.about',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
            ],
        ],
        'email' => [
            'label' => $llPath . ':' . $table . '.email',
            'config' => [
                'type' => 'email',
                'size' => 40,
            ],
        ],
        'phone' => [
            'label' => $llPath . ':' . $table . '.phone',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'max' => 255,
                'eval' => 'trim',
            ],
        ],
        'linked_in_url' => [
            'label' => $llPath . ':' . $table . '.linked_in_url',
            'config' => [
                'type' => 'link',
                'size' => 40,
                'allowedTypes' => ['url'],
            ],
        ],
        'website_url' => [
            'label' => $llPath . ':' . $table . '.website_url',
            'config' => [
                'type' => 'link',
                'size' => 40,
                'allowedTypes' => ['url'],
            ],
        ],
        'images' => [
            'label' => $llPath . ':' . $table . '.images',
            'config' => [
                'type' => 'file',
                'maxitems' => 99,
                'minitems' => 0,
                'allowed' => 'common-image-types',
            ],
        ],
        'categories' => [
            'config' => [
                'type' => 'category',
            ],
        ],
        'top' => [
            'label' => $llPath . ':' . $table . '.top',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'items' => [
                    ['label' => ''],
                ],
            ],
        ],
    ],
    'types' => [
        '0' => [
            'showitem' => '
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
                    first_name, last_name, position, about, top,
                --div--;' . $llPath . ':' . $table . '.tab_contact,
                    email, phone, linked_in_url, website_url,
                --div--;' . $llPath . ':' . $table . '.tab_media,
                    images,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:categories,
                    categories,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
                    sys_language_uid, l10n_parent, l10n_diffsource,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
                    hidden
            ',
        ],
    ],
];
