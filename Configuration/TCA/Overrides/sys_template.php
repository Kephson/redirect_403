<?php
defined('TYPO3') || die();

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

(function ($extKey = 'redirect_403') {
    ExtensionManagementUtility::addStaticFile($extKey, 'Configuration/TypoScript', 'Redirect error 403 to login page');
})();
