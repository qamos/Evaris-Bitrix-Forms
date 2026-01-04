<?php
/**
 * Evaris Bitrix Forms
 * Модуль форм с отправкой в Telegram для 1C-Битрикс
 * 
 * @author Evaris Digital Agency
 * @link https://evaris.ru/
 * @version 1.0.0
 */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

// Подключаем класс для работы с Telegram
CModule::AddAutoloadClasses(
    'evaris.forms',
    [
        'CEvarisFormsTelegram' => 'classes/general/telegram.php',
        'CEvarisFormsHelper' => 'classes/general/helper.php',
    ]
);
