# Evaris Bitrix Forms

Модуль форм обратной связи для 1C-Битрикс с отправкой заявок в Telegram и на Email.

![Bitrix Version](https://img.shields.io/badge/Bitrix-20.0%2B-blue)
![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-purple)
![License](https://img.shields.io/badge/License-GPL%20v2-green)

## Возможности

- 📱 Отправка заявок в Telegram
- 📧 Дублирование на Email
- ⚡ AJAX отправка без перезагрузки
- 🛡️ Защита от спама (honeypot + time check)
- 🎨 Красивый дизайн из коробки
- ⚙️ Настройка через админку
- 🔧 Гибкие параметры компонента

## Установка

### Способ 1: Через маркетплейс (скоро)

### Способ 2: Вручную

1. Скопируйте папку `evaris.forms` в `/local/modules/` или `/bitrix/modules/`
2. Перейдите в **Настройки → Настройки продукта → Модули**
3. Найдите "Evaris Forms" и нажмите "Установить"
4. Настройте Telegram в **Настройки → Настройки модулей → Evaris Forms**

## Настройка Telegram

1. Откройте [@BotFather](https://t.me/BotFather) в Telegram
2. Отправьте `/newbot` и следуйте инструкциям
3. Скопируйте полученный токен
4. Откройте [@userinfobot](https://t.me/userinfobot) и отправьте `/start`
5. Скопируйте ваш Chat ID
6. Вставьте токен и Chat ID в настройках модуля
7. Нажмите "Проверить подключение"

## Использование

### Базовый вызов

```php
<?$APPLICATION->IncludeComponent(
    "evaris:form.telegram",
    ".default",
    []
);?>
```

### С параметрами

```php
<?$APPLICATION->IncludeComponent(
    "evaris:form.telegram",
    ".default",
    [
        "FORM_TITLE" => "Обратная связь",
        "FIELDS" => ["name", "email", "phone", "message"],
        "REQUIRED" => ["email", "phone"],
        "BUTTON_TEXT" => "Отправить заявку",
        "SUCCESS_MESSAGE" => "Спасибо! Мы свяжемся с вами в ближайшее время.",
        "USE_AJAX" => "Y"
    ]
);?>
```

## Параметры компонента

| Параметр | Тип | Описание | По умолчанию |
|----------|-----|----------|--------------|
| `FORM_TITLE` | string | Заголовок формы | "Обратная связь" |
| `FIELDS` | array | Поля формы | ["name", "email", "phone", "message"] |
| `REQUIRED` | array | Обязательные поля | ["email"] |
| `BUTTON_TEXT` | string | Текст кнопки | "Отправить" |
| `SUCCESS_MESSAGE` | string | Сообщение успеха | "Спасибо! Ваша заявка отправлена." |
| `USE_AJAX` | Y/N | AJAX отправка | Y |

## Доступные поля

- `name` — Имя
- `email` — Email
- `phone` — Телефон
- `message` — Сообщение
- `company` — Компания
- `subject` — Тема

## Кастомизация

### CSS классы

```css
.evaris-form-wrapper { }    /* Обёртка */
.evaris-form { }            /* Форма */
.evaris-form__title { }     /* Заголовок */
.evaris-form__group { }     /* Группа поля */
.evaris-form__submit { }    /* Кнопка */
.evaris-form-success { }    /* Сообщение успеха */
.evaris-form-error { }      /* Сообщение ошибки */
```

### Свой шаблон

1. Скопируйте `.default` в `/local/templates/YOUR_TEMPLATE/components/evaris/form.telegram/`
2. Переименуйте в нужное имя шаблона
3. Отредактируйте `template.php` и `style.css`

## Структура модуля

```
evaris.forms/
├── classes/general/
│   ├── telegram.php      # Класс для Telegram API
│   └── helper.php        # Вспомогательные функции
├── components/evaris/form.telegram/
│   ├── class.php         # Класс компонента
│   ├── .parameters.php   # Параметры
│   ├── .description.php  # Описание
│   └── .default/         # Шаблон
├── install/
│   ├── index.php         # Установщик
│   └── version.php       # Версия
├── lang/ru/              # Локализация
├── include.php           # Точка входа
├── options.php           # Страница настроек
└── README.md
```

## Changelog

### 1.0.0
- Первый релиз
- Компонент формы с AJAX
- Отправка в Telegram и Email
- Настройки в админке
- Защита от спама

## Разработчик

**Evaris Digital Agency**
- Сайт: [evaris.ru](https://evaris.ru/)
- Telegram: [@qamos](https://t.me/qamos)
- Email: hello@evaris.ru

## Лицензия

GPL v2 or later
