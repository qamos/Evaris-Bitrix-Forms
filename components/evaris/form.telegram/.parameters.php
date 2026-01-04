<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$arComponentParameters = [
    'GROUPS' => [],
    'PARAMETERS' => [
        'FORM_TITLE' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('EVARIS_FORM_PARAM_TITLE'),
            'TYPE' => 'STRING',
            'DEFAULT' => 'Обратная связь'
        ],
        'FIELDS' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('EVARIS_FORM_PARAM_FIELDS'),
            'TYPE' => 'LIST',
            'MULTIPLE' => 'Y',
            'VALUES' => [
                'name' => Loc::getMessage('EVARIS_FORM_FIELD_NAME'),
                'email' => 'Email',
                'phone' => Loc::getMessage('EVARIS_FORM_FIELD_PHONE'),
                'message' => Loc::getMessage('EVARIS_FORM_FIELD_MESSAGE'),
                'company' => Loc::getMessage('EVARIS_FORM_FIELD_COMPANY'),
                'subject' => Loc::getMessage('EVARIS_FORM_FIELD_SUBJECT'),
            ],
            'DEFAULT' => ['name', 'email', 'phone', 'message']
        ],
        'REQUIRED' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('EVARIS_FORM_PARAM_REQUIRED'),
            'TYPE' => 'LIST',
            'MULTIPLE' => 'Y',
            'VALUES' => [
                'name' => Loc::getMessage('EVARIS_FORM_FIELD_NAME'),
                'email' => 'Email',
                'phone' => Loc::getMessage('EVARIS_FORM_FIELD_PHONE'),
                'message' => Loc::getMessage('EVARIS_FORM_FIELD_MESSAGE'),
            ],
            'DEFAULT' => ['email']
        ],
        'BUTTON_TEXT' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('EVARIS_FORM_PARAM_BUTTON'),
            'TYPE' => 'STRING',
            'DEFAULT' => 'Отправить'
        ],
        'SUCCESS_MESSAGE' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('EVARIS_FORM_PARAM_SUCCESS'),
            'TYPE' => 'STRING',
            'DEFAULT' => 'Спасибо! Ваша заявка отправлена.'
        ],
        'USE_AJAX' => [
            'PARENT' => 'BASE',
            'NAME' => Loc::getMessage('EVARIS_FORM_PARAM_AJAX'),
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'Y'
        ],
    ]
];
