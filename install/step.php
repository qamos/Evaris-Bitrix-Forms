<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);
?>

<form action="<?php echo $APPLICATION->GetCurPage(); ?>">
    <?php echo bitrix_sessid_post(); ?>
    <input type="hidden" name="lang" value="<?php echo LANGUAGE_ID; ?>">
    <input type="hidden" name="id" value="evaris.forms">
    <input type="hidden" name="install" value="Y">
    <input type="hidden" name="step" value="2">
    
    <div style="padding: 20px;">
        <h2 style="color: #F36049;">✅ Модуль успешно установлен!</h2>
        <p>Теперь вы можете:</p>
        <ul>
            <li>Настроить Telegram бота в <a href="/bitrix/admin/settings.php?lang=<?php echo LANGUAGE_ID; ?>&mid=evaris.forms">настройках модуля</a></li>
            <li>Использовать компонент <code>evaris:form.telegram</code> на страницах сайта</li>
        </ul>
        
        <h3>Быстрый старт:</h3>
        <pre style="background: #f5f5f5; padding: 15px; border-radius: 8px;">&lt;?$APPLICATION->IncludeComponent(
    "evaris:form.telegram",
    ".default",
    [
        "FORM_TITLE" => "Обратная связь",
        "FIELDS" => ["name", "email", "phone", "message"],
        "REQUIRED" => ["email"],
    ]
);?&gt;</pre>
    </div>
    
    <input type="submit" value="<?php echo Loc::getMessage('MOD_BACK'); ?>" class="adm-btn-save">
</form>
