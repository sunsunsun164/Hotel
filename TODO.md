# TODO

## Step 1 — Исправить BookingController
- [x] Убрать использование несуществующей переменной `$roomId` (заменить на `$room->id`).

## Step 2 — Сформировать план оптимизаций по остальным контроллерам
- [ ] Прочитать и проанализировать контроллеры: `ReviewController`, `ProfileController`, `HotelController`, `StaffHotelManagementController`.
- [ ] Сравнить паттермы с BookingController и выбрать общий стиль сокращения.

## Step 3 — Внести правки
- [x] `ReviewController`: унификация авторизации админа, сокращение проверок.
- [x] `ProfileController`: укоротить сбор данных через `latest()`.
- [x] `HotelController`: упростить фильтрацию через `when()`.

- [x] `StaffHotelManagementController`: частично сократить повторяющуюся логику доступа.
- [x] `Controller`: вынести `authorizeAdmin()` для сокращения дублей.
- [x] `ReviewController`: дополнительно сократить `adminIndex()`. 




## Step 4 — Проверка
- [ ] Прогнать тесты/линтер (если настроено) или хотя бы `php artisan route:list`.

