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
    <input type="hidden" name="uninstall" value="Y">
    <input type="hidden" name="step" value="2">
    
    <div style="padding: 20px;">
        <h2>Модуль удалён</h2>
        <p>Все настройки и компоненты модуля были удалены.</p>
    </div>
    
    <input type="submit" value="<?php echo Loc::getMessage('MOD_BACK'); ?>" class="adm-btn-save">
</form>
