<?php
/**
 * Класс для работы с Telegram Bot API
 */

use Bitrix\Main\Config\Option;

class CEvarisFormsTelegram
{
    private $botToken;
    private $chatId;
    
    public function __construct()
    {
        $this->botToken = Option::get('evaris.forms', 'telegram_bot_token', '');
        $this->chatId = Option::get('evaris.forms', 'telegram_chat_id', '');
    }
    
    /**
     * Отправить сообщение в Telegram
     * 
     * @param string $message Текст сообщения
     * @return array Результат
     */
    public function sendMessage($message)
    {
        if (empty($this->botToken) || empty($this->chatId)) {
            return [
                'success' => false,
                'error' => 'Telegram не настроен'
            ];
        }
        
        $url = "https://api.telegram.org/bot{$this->botToken}/sendMessage";
        
        $data = [
            'chat_id' => $this->chatId,
            'text' => $message,
            'parse_mode' => 'HTML',
            'disable_web_page_preview' => true
        ];
        
        $options = [
            'http' => [
                'method' => 'POST',
                'header' => 'Content-Type: application/x-www-form-urlencoded',
                'content' => http_build_query($data),
                'timeout' => 10
            ]
        ];
        
        $context = stream_context_create($options);
        $result = @file_get_contents($url, false, $context);
        
        if ($result === false) {
            return [
                'success' => false,
                'error' => 'Ошибка соединения с Telegram API'
            ];
        }
        
        $response = json_decode($result, true);
        
        if (!empty($response['ok'])) {
            return ['success' => true];
        }
        
        return [
            'success' => false,
            'error' => $response['description'] ?? 'Неизвестная ошибка'
        ];
    }
    
    /**
     * Форматировать данные формы для отправки
     * 
     * @param array $data Данные формы
     * @param string $formTitle Название формы
     * @return string
     */
    public function formatFormData($data, $formTitle = 'Новая заявка')
    {
        $siteName = Option::get('main', 'site_name', $_SERVER['SERVER_NAME']);
        
        $message = "📩 <b>{$formTitle}</b>\n\n";
        
        $labels = [
            'name' => '👤 Имя',
            'email' => '📧 Email',
            'phone' => '📱 Телефон',
            'message' => '💬 Сообщение',
            'company' => '🏢 Компания',
            'subject' => '📋 Тема'
        ];
        
        foreach ($data as $key => $value) {
            if (empty($value)) continue;
            
            $label = $labels[$key] ?? ucfirst($key);
            $message .= "{$label}: {$value}\n";
        }
        
        $message .= "\n🌐 Сайт: {$siteName}";
        $message .= "\n🕐 " . date('d.m.Y H:i');
        
        if (!empty($_SERVER['HTTP_REFERER'])) {
            $message .= "\n📄 Страница: " . $_SERVER['HTTP_REFERER'];
        }
        
        return $message;
    }
    
    /**
     * Проверить подключение к боту
     * 
     * @return array
     */
    public function testConnection()
    {
        if (empty($this->botToken)) {
            return [
                'success' => false,
                'error' => 'Токен бота не указан'
            ];
        }
        
        $url = "https://api.telegram.org/bot{$this->botToken}/getMe";
        $result = @file_get_contents($url);
        
        if ($result === false) {
            return [
                'success' => false,
                'error' => 'Не удалось подключиться к Telegram API'
            ];
        }
        
        $response = json_decode($result, true);
        
        if (!empty($response['ok'])) {
            return [
                'success' => true,
                'bot_name' => $response['result']['username'] ?? ''
            ];
        }
        
        return [
            'success' => false,
            'error' => $response['description'] ?? 'Ошибка API'
        ];
    }
}
