<?php

declare(strict_types=1);

use MarekSkopal\MsTeam\Controller\MemberController;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') or die();

ExtensionUtility::configurePlugin(
    'MsTeam',
    'Team',
    [MemberController::class => 'list, show'],
    [],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
);
