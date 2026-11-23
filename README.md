# Hotel Cataga Club – Semana 15 (Laravel 11 + MySQL)

Estos archivos se copian ENCIMA de un proyecto Laravel nuevo.

## Pasos (PowerShell, XAMPP encendido: Apache + MySQL)
1. Crear el proyecto:
   composer create-project laravel/laravel hotel-cataga
   cd hotel-cataga
2. Copiar el contenido de esta carpeta (app, bootstrap, config, database, resources, routes) dentro del proyecto, aceptando reemplazar archivos
   (se reemplazan bootstrap/app.php, routes/web.php y database/seeders/DatabaseSeeder.php).
3. En phpMyAdmin crear la base vacía: hotel_db  (utf8mb4_unicode_ci)
4. Editar .env:
   APP_TIMEZONE=America/Lima
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=hotel_db
   DB_USERNAME=root
   DB_PASSWORD=
   SESSION_DRIVER=file
   BOT_TOKEN=CLAVE_SECRETA_HOTEL_CATAGA
5. php artisan migrate --seed
6. php artisan serve   ->  http://127.0.0.1:8000

## Usuarios de prueba (clave 123456)
Cliente: juan@gmail.com | maria@gmail.com
Recepcionista: recep01@hotelcataga.pe | recep02@hotelcataga.pe

## Demo del bot
http://127.0.0.1:8000/simulador-bot  (elige el QR generado y envía el pago)
