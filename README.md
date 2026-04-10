# Email -> Telegram (unread only)

Python-бот, который:

- подключается к почтовому ящику по IMAP;
- находит **только непрочитанные** письма (`UNSEEN`);
- отправляет краткую информацию о письме в Telegram-чат.

## Возможности

- обработка только новых/непрочитанных писем;
- пересылка в Telegram: отправитель, тема, дата и превью текста;
- режим работы в цикле (проверка каждые N секунд);
- режим одноразового запуска (`RUN_ONCE=true`);
- можно отмечать письма прочитанными после отправки (`MARK_AS_SEEN=true`).

## Требования

- Python 3.10+;
- IMAP-доступ к вашей почте (например Gmail, Yandex, Mail.ru и т.д.);
- Telegram bot token и chat id.

## Установка

```bash
python3 -m venv .venv
source .venv/bin/activate
pip install -r requirements.txt
```

## Настройка

Создайте `.env` (или экспортируйте переменные окружения):

```bash
IMAP_HOST=imap.example.com
IMAP_PORT=993
IMAP_USER=your_email@example.com
IMAP_PASSWORD=your_password_or_app_password
IMAP_FOLDER=INBOX

TELEGRAM_BOT_TOKEN=123456789:AA...
TELEGRAM_CHAT_ID=-1001234567890

POLL_INTERVAL_SECONDS=60
MARK_AS_SEEN=true
RUN_ONCE=false
LOG_LEVEL=INFO
```

### Как получить `TELEGRAM_BOT_TOKEN`

1. Откройте `@BotFather` в Telegram.
2. Выполните `/newbot`.
3. Скопируйте выданный токен.

### Как получить `TELEGRAM_CHAT_ID`

Варианты:

- для личного чата: напишите боту, затем откройте  
  `https://api.telegram.org/bot<YOUR_TOKEN>/getUpdates`  
  и найдите `chat.id`;
- для группы/канала: добавьте бота в чат и отправьте сообщение, затем снова проверьте `getUpdates`.

## Запуск

### В цикле (постоянный режим)

```bash
export $(grep -v '^#' .env | xargs)
python3 bot.py
```

### Один проход (удобно для cron)

```bash
export $(grep -v '^#' .env | xargs)
RUN_ONCE=true python3 bot.py
```

## Важно

- Для Gmail обычно требуется пароль приложения (App Password), а не обычный пароль.
- Если `MARK_AS_SEEN=false`, одни и те же непрочитанные письма будут отправляться повторно каждый цикл.
