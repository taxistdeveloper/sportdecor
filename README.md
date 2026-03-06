# SportDecor — сайт наградной продукции

Коммерческий сайт для компании по продаже кубков, медалей, статуэток, дипломов и корпоративных наград.

## Технологии

- HTML5, CSS3, TailwindCSS, JavaScript
- PHP, MySQL

## Установка

1. Скопируйте проект в `htdocs` (MAMP) или корень веб-сервера.

2. Создайте базу данных и инициализируйте таблицы:
   - Откройте в браузере: `http://localhost/sportdecor/config/init_db.php`
   - Или создайте БД `sportdecor` вручную и выполните SQL из `config/init_db.php`

3. Настройте подключение в `config/database.php`:
   - DB_HOST, DB_NAME, DB_USER, DB_PASS

4. При необходимости измените BASE_URL в `config/settings.php` (по умолчанию `/sportdecor`).

## Структура

```
/css          — стили
/js           — скрипты
/images       — изображения (uploads, categories)
/admin        — админ-панель
/config       — конфигурация, БД
/includes     — header, footer, функции
index.php     — главная
catalog.php   — каталог с фильтрами
product.php   — карточка товара
contact.php   — контакты
```

## Админ-панель

- URL: `http://localhost/sportdecor/admin/`
- Логин: `admin`
- Пароль: `admin123` (смените в `config/settings.php`!)

Функции: добавление/редактирование/удаление товаров, загрузка фото.
