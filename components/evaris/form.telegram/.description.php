<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$arComponentDescription = [
    'NAME' => Loc::getMessage('EVARIS_FORM_COMPONENT_NAME'),
    'DESCRIPTION' => Loc::getMessage('EVARIS_FORM_COMPONENT_DESC'),
    'PATH' => [
        'ID' => 'evaris',
        'NAME' => 'Evaris'
    ],
    'ICON' => '/images/icon.gif',
];
