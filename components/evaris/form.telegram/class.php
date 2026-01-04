<?php
/**
 * Компонент формы с отправкой в Telegram
 */

use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

Loc::loadMessages(__FILE__);

class CEvarisFormTelegram extends CBitrixComponent
{
    private $moduleId = 'evaris.forms';
    
    public function executeComponent()
    {
        // Подключаем модуль
        if (!CModule::IncludeModule($this->moduleId)) {
            ShowError('Модуль evaris.forms не установлен');
            return;
        }
        
        // Обработка отправки формы
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['evaris_form_submit'])) {
            $this->processForm();
        }
        
        // Подготовка данных для шаблона
        $this->prepareResult();
        
        // Подключаем шаблон
        $this->includeComponentTemplate();
    }
    
    /**
     * Подготовка данных для шаблона
     */
    private function prepareResult()
    {
        $this->arResult['FORM_ID'] = 'evaris_form_' . $this->randString(8);
        $this->arResult['FORM_TITLE'] = $this->arParams['FORM_TITLE'] ?? Loc::getMessage('EVARIS_FORM_DEFAULT_TITLE');
        $this->arResult['BUTTON_TEXT'] = $this->arParams['BUTTON_TEXT'] ?? Loc::getMessage('EVARIS_FORM_DEFAULT_BUTTON');
        $this->arResult['SUCCESS_MESSAGE'] = $this->arParams['SUCCESS_MESSAGE'] ?? Loc::getMessage('EVARIS_FORM_SUCCESS');
        
        // Поля формы
        $fields = $this->arParams['FIELDS'] ?? ['name', 'email', 'phone', 'message'];
        $required = $this->arParams['REQUIRED'] ?? ['email'];
        
        $fieldLabels = [
            'name' => Loc::getMessage('EVARIS_FORM_FIELD_NAME'),
            'email' => 'Email',
            'phone' => Loc::getMessage('EVARIS_FORM_FIELD_PHONE'),
            'message' => Loc::getMessage('EVARIS_FORM_FIELD_MESSAGE'),
            'company' => Loc::getMessage('EVARIS_FORM_FIELD_COMPANY'),
            'subject' => Loc::getMessage('EVARIS_FORM_FIELD_SUBJECT'),
        ];
        
        $fieldTypes = [
            'name' => 'text',
            'email' => 'email',
            'phone' => 'tel',
            'message' => 'textarea',
            'company' => 'text',
            'subject' => 'text',
        ];
        
        $this->arResult['FIELDS'] = [];
        foreach ($fields as $field) {
            $this->arResult['FIELDS'][$field] = [
                'NAME' => $field,
                'LABEL' => $fieldLabels[$field] ?? ucfirst($field),
                'TYPE' => $fieldTypes[$field] ?? 'text',
                'REQUIRED' => in_array($field, $required)
            ];
        }
        
        // AJAX
        $this->arResult['USE_AJAX'] = $this->arParams['USE_AJAX'] !== 'N';
        $this->arResult['FORM_TIME'] = time();
    }
    
    /**
     * Обработка формы
     */
    private function processForm()
    {
        global $APPLICATION;
        
        // Проверка CSRF
        if (!check_bitrix_sessid()) {
            $this->arResult['ERROR'] = 'Ошибка безопасности';
            return;
        }
        
        // Собираем данные формы
        $formData = [];
        $fields = $this->arParams['FIELDS'] ?? ['name', 'email', 'phone', 'message'];
        
        foreach ($fields as $field) {
            $formData[$field] = trim($_POST[$field] ?? '');
        }
        
        // Проверка на спам
        if (CEvarisFormsHelper::isSpam($_POST)) {
            $this->arResult['SUCCESS'] = true; // Не говорим спамеру об ошибке
            return;
        }
        
        // Валидация
        $required = $this->arParams['REQUIRED'] ?? ['email'];
        foreach ($required as $field) {
            if (empty($formData[$field])) {
                $this->arResult['ERROR'] = 'Заполните обязательные поля';
                return;
            }
        }
        
        // Валидация email
        if (!empty($formData['email']) && !CEvarisFormsHelper::validateEmail($formData['email'])) {
            $this->arResult['ERROR'] = 'Некорректный email';
            return;
        }
        
        // Очистка телефона
        if (!empty($formData['phone'])) {
            $formData['phone'] = CEvarisFormsHelper::cleanPhone($formData['phone']);
        }
        
        $formTitle = $this->arParams['FORM_TITLE'] ?? 'Новая заявка';
        $success = false;
        
        // Отправка в Telegram
        if (Option::get($this->moduleId, 'telegram_enabled', 'N') === 'Y') {
            $telegram = new CEvarisFormsTelegram();
            $message = $telegram->formatFormData($formData, $formTitle);
            $result = $telegram->sendMessage($message);
            $success = $result['success'] || $success;
        }
        
        // Отправка Email
        if (Option::get($this->moduleId, 'email_enabled', 'Y') === 'Y') {
            $emailResult = CEvarisFormsHelper::sendEmail($formData, $formTitle);
            $success = $emailResult || $success;
        }
        
        if ($success) {
            $this->arResult['SUCCESS'] = true;
        } else {
            $this->arResult['ERROR'] = 'Произошла ошибка при отправке. Попробуйте позже.';
        }
    }
}
