# 🖥️ Sistema de Monitoreo Backend (Laravel)

Backend desarrollado con **Laravel**, plantilla para manejar aplicaciones de backend con un enfoque modular y mantenible.

---

## 💻 Tecnologías utilizadas

- **PHP 8+ / Laravel 10** – Framework moderno con arquitectura MVC y soporte para servicios, jobs y eventos.
- **MySQL / PostgreSQL** – Base de datos relacional para almacenamiento confiable de información de redes y tickets.
- **Composer** – Gestión de dependencias y paquetes.
- **Laravel Eloquent ORM** – Interacción elegante y segura con la base de datos.
- **Laravel Sanctum / Passport** – Autenticación y manejo de API tokens (opcional).
- **Testing con PHPUnit** – Cobertura de pruebas unitarias y funcionales para asegurar calidad del código.

---

## 🎯 Propósito

Plantilla de backend que sirve como base para obtener un código modular y mantenible:

- **Estructura modular**: cada recurso (CPEs, Nodos, Redes, Tickets) tiene su propio controlador, servicio y modelo, facilitando la escalabilidad.
- **Mantenibilidad**: siguiendo buenas prácticas de Laravel, el código es limpio, reutilizable y fácil de extender.
- **API RESTful**: permite integrar cualquier frontend (SPA, apps móviles) de manera rápida.

---

1. Clonar el repositorio
    ```
    git clone https://github.com/ArzeCarlos/PlantillaBackendR.git
    cd PlantillaBackendR
    ```
2. Instalar dependencias con Composer
    ```
    composer install
    ```
3. Configurar variables de entorno
    ```
    cp .env.example .env
    Editar con el .env credenciales de la base de datos.
    ```
4. Migrar la base de datos
    ```
    php artisan migrate
    ```
