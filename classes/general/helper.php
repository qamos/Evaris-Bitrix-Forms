<?php
/**
 * Вспомогательный класс
 */

use Bitrix\Main\Config\Option;

class CEvarisFormsHelper
{
    /**
     * Отправить Email
     * 
     * @param array $data Данные формы
     * @param string $formTitle Название формы
     * @return bool
     */
    public static function sendEmail($data, $formTitle = 'Новая заявка')
    {
        $emailTo = Option::get('evaris.forms', 'email_to', Option::get('main', 'email_from'));
        
        if (empty($emailTo)) {
            return false;
        }
        
        $siteName = Option::get('main', 'site_name', $_SERVER['SERVER_NAME']);
        
        $subject = "{$formTitle} с сайта {$siteName}";
        
        $body = "<html><body>";
        $body .= "<h2>{$formTitle}</h2>";
        $body .= "<table style='border-collapse: collapse;'>";
        
        $labels = [
            'name' => 'Имя',
            'email' => 'Email',
            'phone' => 'Телефон',
            'message' => 'Сообщение',
            'company' => 'Компания',
            'subject' => 'Тема'
        ];
        
        foreach ($data as $key => $value) {
            if (empty($value)) continue;
            
            $label = $labels[$key] ?? ucfirst($key);
            $body .= "<tr>";
            $body .= "<td style='padding: 8px; border: 1px solid #ddd; font-weight: bold;'>{$label}</td>";
            $body .= "<td style='padding: 8px; border: 1px solid #ddd;'>" . htmlspecialchars($value) . "</td>";
            $body .= "</tr>";
        }
        
        $body .= "</table>";
        $body .= "<p style='color: #666; margin-top: 20px;'>";
        $body .= "Отправлено: " . date('d.m.Y H:i') . "<br>";
        if (!empty($_SERVER['HTTP_REFERER'])) {
            $body .= "Страница: " . htmlspecialchars($_SERVER['HTTP_REFERER']);
        }
        $body .= "</p>";
        $body .= "</body></html>";
        
        $headers = [
            "MIME-Version: 1.0",
            "Content-type: text/html; charset=UTF-8",
            "From: {$siteName} <" . Option::get('main', 'email_from') . ">"
        ];
        
        if (!empty($data['email'])) {
            $headers[] = "Reply-To: " . $data['email'];
        }
        
        return mail($emailTo, $subject, $body, implode("\r\n", $headers));
    }
    
    /**
     * Валидация email
     * 
     * @param string $email
     * @return bool
     */
    public static function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Очистка телефона
     * 
     * @param string $phone
     * @return string
     */
    public static function cleanPhone($phone)
    {
        return preg_replace('/[^0-9+]/', '', $phone);
    }
    
    /**
     * Проверка на спам (honeypot)
     * 
     * @param array $data
     * @return bool true если спам
     */
    public static function isSpam($data)
    {
        // Honeypot field
        if (!empty($data['website_url'])) {
            return true;
        }
        
        // Time check (слишком быстрая отправка)
        if (!empty($data['form_time'])) {
            $formTime = (int)$data['form_time'];
            if (time() - $formTime < 3) {
                return true;
            }
        }
        
        return false;
    }
}
