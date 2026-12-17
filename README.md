# Лабораторная работа №3

Git, Composer и ООП.

- `composer.json` - PSR-4 автозагрузка `App\` → `src/`.
- `src/MagicClass.php` - магические методы.
- `src/Point.php` - точка на плоскости.
- `src/Vector.php` - длина, проверка на нулевой, перпендикулярность.
- `index.php` - демонстрация.

## Запуск

```bash
composer dump-autoload
php index.php
```

Без аргумента выполняются оба раздела. Номер раздела можно передать аргументом:
`php index.php 1` - магические методы, `php index.php 2` - геометрия.

В Docker (Composer уже в образе):

```bash
docker compose run --rm php
```

## Git

История с ветками и merge-коммитами:

```bash
git log --oneline --graph --all --decorate
```

- `Feature/1` - `composer.json`, `index.php`, `src/.gitkeep`;
- `Feature/2` - `MagicClass`, `Point`, `Vector` и демонстрация в `index.php`;
- обе ветки влиты в `master` merge-коммитами.
