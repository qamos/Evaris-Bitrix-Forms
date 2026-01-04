<?php
/**
 * Страница настроек модуля
 */

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Config\Option;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

Loc::loadMessages(__FILE__);

$moduleId = 'evaris.forms';

// Проверка прав
if (!$USER->IsAdmin()) {
    return;
}

// Сохранение настроек
if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_bitrix_sessid()) {
    if (!empty($_POST['save'])) {
        Option::set($moduleId, 'telegram_enabled', $_POST['telegram_enabled'] ?? 'N');
        Option::set($moduleId, 'telegram_bot_token', trim($_POST['telegram_bot_token'] ?? ''));
        Option::set($moduleId, 'telegram_chat_id', trim($_POST['telegram_chat_id'] ?? ''));
        Option::set($moduleId, 'email_enabled', $_POST['email_enabled'] ?? 'N');
        Option::set($moduleId, 'email_to', trim($_POST['email_to'] ?? ''));
        
        LocalRedirect($APPLICATION->GetCurPageParam('saved=Y', ['saved']));
    }
    
    if (!empty($_POST['test_telegram'])) {
        CModule::IncludeModule($moduleId);
        $telegram = new CEvarisFormsTelegram();
        $result = $telegram->testConnection();
        
        if ($result['success']) {
            $testResult = 'Подключение успешно! Бот: @' . $result['bot_name'];
        } else {
            $testResult = 'Ошибка: ' . $result['error'];
        }
    }
}

// Получаем текущие значения
$telegramEnabled = Option::get($moduleId, 'telegram_enabled', 'N');
$telegramBotToken = Option::get($moduleId, 'telegram_bot_token', '');
$telegramChatId = Option::get($moduleId, 'telegram_chat_id', '');
$emailEnabled = Option::get($moduleId, 'email_enabled', 'Y');
$emailTo = Option::get($moduleId, 'email_to', '');

$aTabs = [
    [
        'DIV' => 'telegram',
        'TAB' => 'Telegram',
        'TITLE' => 'Настройки Telegram'
    ],
    [
        'DIV' => 'email',
        'TAB' => 'Email',
        'TITLE' => 'Настройки Email'
    ],
    [
        'DIV' => 'help',
        'TAB' => 'Справка',
        'TITLE' => 'Как использовать'
    ]
];

$tabControl = new CAdminTabControl('tabControl', $aTabs);

if (!empty($_GET['saved'])) {
    CAdminMessage::ShowMessage([
        'MESSAGE' => 'Настройки сохранены',
        'TYPE' => 'OK'
    ]);
}

if (!empty($testResult)) {
    $messageType = strpos($testResult, 'Ошибка') === false ? 'OK' : 'ERROR';
    CAdminMessage::ShowMessage([
        'MESSAGE' => $testResult,
        'TYPE' => $messageType
    ]);
}
?>

<form method="post" action="<?php echo $APPLICATION->GetCurPage(); ?>?mid=<?php echo $moduleId; ?>&lang=<?php echo LANG; ?>">
    <?php echo bitrix_sessid_post(); ?>
    
    <?php $tabControl->Begin(); ?>
    
    <?php $tabControl->BeginNextTab(); ?>
    <tr>
        <td width="40%">Включить отправку в Telegram:</td>
        <td>
            <input type="checkbox" name="telegram_enabled" value="Y" <?php echo $telegramEnabled === 'Y' ? 'checked' : ''; ?>>
        </td>
    </tr>
    <tr>
        <td>Bot Token:</td>
        <td>
            <input type="text" name="telegram_bot_token" value="<?php echo htmlspecialchars($telegramBotToken); ?>" size="50">
            <br><small style="color: #666;">Получите у @BotFather в Telegram</small>
        </td>
    </tr>
    <tr>
        <td>Chat ID:</td>
        <td>
            <input type="text" name="telegram_chat_id" value="<?php echo htmlspecialchars($telegramChatId); ?>" size="30">
            <br><small style="color: #666;">Узнайте у @userinfobot или ID группы</small>
        </td>
    </tr>
    <tr>
        <td></td>
        <td>
            <input type="submit" name="test_telegram" value="Проверить подключение" class="adm-btn">
        </td>
    </tr>
    
    <?php $tabControl->BeginNextTab(); ?>
    <tr>
        <td width="40%">Включить Email уведомления:</td>
        <td>
            <input type="checkbox" name="email_enabled" value="Y" <?php echo $emailEnabled === 'Y' ? 'checked' : ''; ?>>
        </td>
    </tr>
    <tr>
        <td>Email для уведомлений:</td>
        <td>
            <input type="email" name="email_to" value="<?php echo htmlspecialchars($emailTo); ?>" size="40">
            <br><small style="color: #666;">Оставьте пустым для email из настроек сайта</small>
        </td>
    </tr>
    
    <?php $tabControl->BeginNextTab(); ?>
    <tr>
        <td colspan="2">
            <h3>Использование компонента</h3>
            <p>Добавьте на страницу:</p>
            <pre style="background: #f5f5f5; padding: 15px; border-radius: 8px; overflow-x: auto;">&lt;?$APPLICATION->IncludeComponent(
    "evaris:form.telegram",
    ".default",
    [
        "FORM_TITLE" => "Обратная связь",
        "FIELDS" => ["name", "email", "phone", "message"],
        "REQUIRED" => ["email"],
        "BUTTON_TEXT" => "Отправить"
    ]
);?&gt;</pre>
            
            <h3 style="margin-top: 20px;">Доступные поля</h3>
            <ul>
                <li><code>name</code> — Имя</li>
                <li><code>email</code> — Email</li>
                <li><code>phone</code> — Телефон</li>
                <li><code>message</code> — Сообщение</li>
                <li><code>company</code> — Компания</li>
                <li><code>subject</code> — Тема</li>
            </ul>
            
            <h3 style="margin-top: 20px;">Настройка Telegram</h3>
            <ol>
                <li>Откройте <a href="https://t.me/BotFather" target="_blank">@BotFather</a> и отправьте <code>/newbot</code></li>
                <li>Скопируйте полученный токен в поле "Bot Token"</li>
                <li>Откройте <a href="https://t.me/userinfobot" target="_blank">@userinfobot</a> и отправьте <code>/start</code></li>
                <li>Скопируйте ваш ID в поле "Chat ID"</li>
                <li>Нажмите "Проверить подключение"</li>
            </ol>
            
            <p style="margin-top: 20px; color: #666;">
                Разработано <a href="https://evaris.ru/" target="_blank">Evaris Digital Agency</a>
            </p>
        </td>
    </tr>
    
    <?php $tabControl->Buttons(); ?>
    <input type="submit" name="save" value="Сохранить" class="adm-btn-save">
    
    <?php $tabControl->End(); ?>
</form>
