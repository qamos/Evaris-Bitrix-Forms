<?php
/**
 * Evaris Bitrix Forms - Installation
 */

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Config\Option;

Loc::loadMessages(__FILE__);

class evaris_forms extends CModule
{
    public $MODULE_ID = 'evaris.forms';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;
    public $PARTNER_NAME;
    public $PARTNER_URI;

    public function __construct()
    {
        $arModuleVersion = [];
        include __DIR__ . '/version.php';

        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];

        $this->MODULE_NAME = Loc::getMessage('EVARIS_FORMS_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('EVARIS_FORMS_MODULE_DESCRIPTION');

        $this->PARTNER_NAME = 'Evaris Digital Agency';
        $this->PARTNER_URI = 'https://evaris.ru/';
    }

    public function DoInstall()
    {
        global $APPLICATION;

        ModuleManager::registerModule($this->MODULE_ID);
        
        $this->InstallEvents();
        $this->InstallFiles();
        
        // Устанавливаем настройки по умолчанию
        Option::set($this->MODULE_ID, 'telegram_enabled', 'N');
        Option::set($this->MODULE_ID, 'email_enabled', 'Y');
        
        $APPLICATION->IncludeAdminFile(
            Loc::getMessage('EVARIS_FORMS_INSTALL_TITLE'),
            __DIR__ . '/step.php'
        );
    }

    public function DoUninstall()
    {
        global $APPLICATION;

        $this->UnInstallEvents();
        $this->UnInstallFiles();
        
        // Удаляем настройки
        Option::delete($this->MODULE_ID);

        ModuleManager::unRegisterModule($this->MODULE_ID);

        $APPLICATION->IncludeAdminFile(
            Loc::getMessage('EVARIS_FORMS_UNINSTALL_TITLE'),
            __DIR__ . '/unstep.php'
        );
    }

    public function InstallEvents()
    {
        return true;
    }

    public function UnInstallEvents()
    {
        return true;
    }

    public function InstallFiles()
    {
        // Копируем компоненты
        CopyDirFiles(
            __DIR__ . '/../components',
            $_SERVER['DOCUMENT_ROOT'] . '/local/components',
            true,
            true
        );
        
        return true;
    }

    public function UnInstallFiles()
    {
        // Удаляем компоненты
        DeleteDirFilesEx('/local/components/evaris/');
        
        return true;
    }
}
