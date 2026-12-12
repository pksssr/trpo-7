# Практическая работа №7 — PHP MVC интернет-магазин: каркас и маршрутизация

Минимальный MVC-магазин без фреймворка. `public/index.php` — единая точка входа; `Router` читает таблицу маршрутов; контроллеры подготавливают данные; `views/` отвечает только за HTML. Рабочие данные читаются из `data/`, исходный dataset сохранён отдельно в `dataset/`.

## Запуск
PHP 8.1+: `php -S 127.0.0.1:8000 -t public public/router.php`, затем открыть http://127.0.0.1:8000.

## Проверка
`php tests/run.php` — проверка маршрутов и `pages.json`. Для синтаксиса: `find src public views -name '*.php' -print0 | xargs -0 -n1 php -l`.

## Маршруты из routes.csv

| Метод | Путь | Контроллер | Действие | Результат |
|---|---|---|---|---|
| GET | `/` | HomeController | index | Главная страница из pages.json |
| GET | `/catalog` | CatalogController | index | Учебный каталог |
| GET | `/about` | HomeController | about | Описание магазина |
| GET | `/missing` | ErrorController | notFound | Собственная страница 404 и HTTP 404 |

## Схема MVC
`HTTP request → public/index.php → Router → Controller → render(view, data) → views/layout.php + page view`.

`Router` не формирует HTML и не знает деталей представлений. Контроллер готовит данные и выбирает страницу. Представление не читает CSV/JSON и не выбирает маршрут. `pages.json` используется для названия магазина, слогана и блока преимуществ; `routes.csv` — как обязательная таблица адресов; `assets/shop-logo.svg` — в интерфейсе.
