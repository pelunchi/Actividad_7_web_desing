# 🤖 Robotics School Platform

> Sistema de gestión académica para una escuela de robótica.
> Desarrollado con Laravel 12 y Eloquent ORM.

## 📋 Descripción del Proyecto

Plataforma web para la gestión de cursos, grupos y usuarios de una
escuela de robótica. Permite a profesores gestionar cursos con materiales
didácticos, asignar kits de robótica y organizar estudiantes en grupos
de nivel beginner, intermediate y advanced.

### Roles del sistema
- **Administrative** — Gestión completa de la plataforma
- **Teacher** — Creación y gestión de cursos
- **Student** — Consulta de cursos asignados

## 🗂️ Diagrama ER

![ER Diagram](./docs/er-diagram.png)

<!-- Si no tienes la imagen en /docs, usa la URL de la imagen exportada -->

## 🚀 Instalación

```bash
# 1. Clonar el repositorio
git clone https://github.com/TU_USUARIO/activity7.git
cd activity7

# 2. Instalar dependencias
composer install

# 3. Copiar y configurar el .env
cp .env.example .env
php artisan key:generate

# 4. Crear la base de datos y ejecutar migraciones
php artisan migrate --seed

# 5. Iniciar el servidor
php artisan serve
```

## 🛠️ Tecnologías

- PHP 8.2+
- Laravel 12
- MySQL 8
- Eloquent ORM
- FakerPHP
