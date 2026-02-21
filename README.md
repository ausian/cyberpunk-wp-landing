# Cyberpunk WordPress (Docker + Vite + SCSS)

## Что внутри
- `WordPress + MySQL` через `docker compose`
- Тема `cyberpunk` подключена и активируется автоматически
- Репозиторий содержит текущее состояние контента:
  - дамп БД: `docker/mysql/init/00-seed.sql`
  - плагины: `wordpress/content/plugins`
  - медиа: `wordpress/content/uploads`
- `SCSS` в теме собирается через `Vite`
- Отдельный watcher для авто-сборки стилей/ассетов

## Быстрый старт
1. Поднять окружение:
   ```bash
   docker compose up -d
   ```
   При первом запуске автоматически импортируется БД и контент из репозитория.
2. Открыть сайт: [http://localhost:8080](http://localhost:8080)
3. Админка: [http://localhost:8080/wp-admin](http://localhost:8080/wp-admin)
   - Логин: `admin`
   - Пароль: `admin`

## Тема и SCSS
Тема находится в:
`wordpress/themes/cyberpunk`

Команды сборки:
```bash
cd wordpress/themes/cyberpunk
npm install
npm run build      # единоразовая сборка
npm run dev        # watcher: пересобирает при изменении файлов
npm run lint:scss  # проверка SCSS линтером
```

Vite собирает ассеты в:
`wordpress/themes/cyberpunk/assets/dist`

## Проверка отправки формы (MailHog)
В проект добавлен локальный почтовый перехватчик `MailHog` для проверки формы из секции `promo-form`.

После отправки формы:
- статус на сайте должен быть `?promo_form_status=success`
- письмо должно появиться в интерфейсе MailHog: [http://localhost:8025](http://localhost:8025)

## JavaScript-интерактив
Добавлена модалка в секции `hero`:
- вызов в секции: `wordpress/themes/cyberpunk/template-parts/sections/hero.php`
- компонент модалки: `wordpress/themes/cyberpunk/template-parts/components/modal.php`
- JS (чистый): `wordpress/themes/cyberpunk/assets/src/js/modal.js`
- стили: `wordpress/themes/cyberpunk/assets/src/scss/components/_modal.scss`

Модалка открывается по кнопке «Узнать больше».

## Что можно улучшить
- Расширить ручное тестирование доступности: клавиатурная навигация, фокус-сценарии, проверка со скринридером.
- Доработать контент-модель в админке: валидации полей, подсказки редактору и единые правила заполнения.
- Формализовать дизайн-токены и UI-гайд (типографика, сетка, отступы, контраст) как отдельный документ для команды.

## Остановка окружения
```bash
docker compose down
```

## Полная переинициализация (с чистого состояния из репозитория)
```bash
docker compose down -v
docker compose up -d
```
