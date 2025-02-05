# API Web Generador de Jugadores y Equipos

![PHP](https://img.shields.io/badge/PHP-8.1-777BB4?style=flat&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-9.14%2B-FF2D20?style=flat&logo=laravel&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-Database-003B57?style=flat&logo=sqlite&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-9.5%2B-3C9CD7?style=flat)

[English](README.md) | Español

> **Nota:** Este proyecto fue desarrollado como un reto técnico para una postulación laboral.

### Requisitos
- PHP = 8.1
- Laravel >= 9.14
- Base de datos SQLite

Este reto no requiere ninguna librería adicional. NO MODIFIQUES los archivos `composer.json` o `composer.lock`, ya que esto puede provocar fallos en las pruebas.
El proyecto ya incluye una base de datos SQLite de ejemplo en `/database/database.sqlite`. Por favor, no cambies la estructura de la base de datos creando archivos de seed o migración, ya que esto también puede provocar fallos en las pruebas.

### Instalación

- Ejecuta el comando de instalación de Composer: `composer install`
- Para iniciar el servidor de la API ejecuta: `php artisan serve --port=3000`
- Para ejecutar las pruebas usa el comando: `php artisan test`
