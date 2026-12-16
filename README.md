# Panel web de personas e intereses

Área/Categoría: Lenguajes de Programación | Periodo: 2026-2 | Estado: Completado

## Equipo de trabajo

- [Jeremy Llerena](https://github.com/AlexGamerylo)

## Capturas / Demo

![Registro de una persona con sus intereses](docs/screenshots/main.png)

![Panel con los totales](docs/screenshots/panel.png)

![Gestión de usuarios](docs/screenshots/usuarios.png)

Las capturas usan datos de prueba (`@example.com`).

## Funcionalidad

- [x] Proyecto Laravel 12 con MySQL (XAMPP) y autenticación con Fortify [Commit](https://github.com/AlexGamerylo/panel-personas-laravel/commit/10d1611)
- [x] Dashboard con totales, registro de personas e intereses (relación muchos a muchos) y listado de usuarios [Commit](https://github.com/AlexGamerylo/panel-personas-laravel/commit/bc2b047)
- [x] Login y registro con layout de invitados y barra de navegación [Commit](https://github.com/AlexGamerylo/panel-personas-laravel/commit/8540582)

## Tecnologías

`PHP 8.2` | `Laravel 12` | `Fortify` | `Blade` | `MySQL` | `Vite`

## Ejecución

```bash
git clone https://github.com/AlexGamerylo/panel-personas-laravel.git
cd panel-personas-laravel
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
# crear la base de datos "ejemploseg" en MySQL (XAMPP)
php artisan migrate
php artisan serve
```

## Métricas de Progreso

| Indicador | Valor |
|---|---|
| Commits totales | 10 |
| Issues/PRs fusionados | 2/2 issues · 4/4 PRs |
| Cobertura de pruebas | 0 % |
| Última actualización | 2026-12-16 |

## Retrospectiva y Aprendizajes

- **Habilidades desarrolladas:** estructurar una app web con el patrón MVC, rutas protegidas y migraciones.
- **Qué funcionó bien:** usar `Route::resource` y un layout común para todas las vistas internas.
- **Qué se podría mejorar:** faltan las acciones de editar y eliminar personas e intereses, y pruebas automáticas.
- **Conceptos técnicos clave aplicados:** lenguaje interpretado (PHP), framework web, ORM Eloquent y relaciones entre modelos.
