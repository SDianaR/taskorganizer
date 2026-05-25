# TaskOrganizer

Sistema web desarrollado como proyecto académico utilizando arquitectura MVC nativa en PHP y CRUD en Laravel para la gestión de tareas.

## Descripción

TaskOrganizer permite a los usuarios registrarse e iniciar sesión para administrar tareas de manera sencilla. El sistema incluye funcionalidades de autenticación, creación y administración de tareas y actualización dinámica de estados utilizando AJAX.

## Funcionalidades implementadas

### MVC Nativo (PHP)

- Registro de usuarios
- Inicio de sesión
- Dashboard principal
- Crear tareas
- Editar tareas
- Eliminar tareas
- Cambiar estado de tareas
- Actualización del estado usando AJAX sin recargar la página

### Laravel CRUD

- Crear tareas
- Mostrar tareas
- Eliminar tareas
- Gestión de tareas mediante migraciones y modelos de Laravel

## Tecnologías utilizadas

- PHP
- Laravel 12
- MySQL
- phpMyAdmin
- HTML5
- CSS3
- JavaScript
- AJAX
- XAMPP
- Git y GitHub

## Instalación

### Clonar repositorio

```bash
git clone https://github.com/SDianaR/taskorganizer.git
```

### Configurar base de datos

1. Abrir XAMPP
2. Iniciar Apache y MySQL
3. Abrir phpMyAdmin
4. Crear base de datos:

```sql
taskorganizer
```

### Ejecutar MVC nativo

Colocar proyecto dentro de:

```bash
C:\xampp\htdocs\taskorganizer
```

Ingresar desde:

```bash
http://localhost/taskorganizer/mvc_nativo/public/
```

### Ejecutar Laravel

Entrar a la carpeta:

```bash
cd laravel_tareas
```

Ejecutar:

```bash
php artisan serve
```

Abrir:

```bash
http://127.0.0.1:8000
```

## Estructura del proyecto

```bash
taskorganizer/
│
├── mvc_nativo/
│   ├── models/
│   ├── views/
│   ├── controllers/
│   └── public/
│
├── laravel_tareas/
│   ├── app/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   └── public/
```

## Uso de IA

Se utilizó inteligencia artificial como herramienta de apoyo para:

- Corrección de errores
- Explicación de código
- Optimización de consultas
- Orientación durante el desarrollo

Todo el código fue revisado, probado y adaptado durante el desarrollo del proyecto.

## Repositorio

Repositorio del proyecto:

https://github.com/SDianaR/taskorganizer

## Alumna

Diana Guadalupe Rivera Navas
Técnico en Ingeniería de la Computación
