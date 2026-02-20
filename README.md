# Cyberpunk WordPress (Docker + Vite + SCSS)

## Что внутри
- `WordPress + MySQL` через `docker compose`
- Тема `cyberpunk` подключена и активируется автоматически
- `SCSS` в теме собирается через `Vite`
- Отдельный watcher для авто-сборки стилей/ассетов

## Быстрый старт
1. Поднять окружение:
   ```bash
   docker compose up -d
   ```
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
```

Vite собирает ассеты в:
`wordpress/themes/cyberpunk/assets/dist`

## Остановка окружения
```bash
docker compose down
```
