# 🏨 Hotel Cataga Club – Sistema de Reservas y Pagos

Sistema web hecho con **Laravel 11 + MySQL** para gestionar las reservas de habitaciones del Hotel Cataga Club y validar los pagos con **QR dinámico**, evitando fraudes por suplantación del QR o reclamos de pagos que nunca llegaron.

## 📌 Problema que resuelve

Los huéspedes pagaban por transferencia BCP o por QR (Yape). Se presentaron fraudes (cambio del QR legítimo por uno falso) y clientes que decían haber pagado sin que el dinero entrara a la cuenta del hotel.

**Solución:** cada reserva genera un QR único con tiempo de vida de 15 minutos. Un bot (BotPagos) avisa a recepción cuando el pago se realiza, y la recepcionista concilia y confirma el pago desde un panel.

## ✨ Funcionalidades

- Inicio de sesión con dos perfiles: **Cliente** y **Recepcionista**
- Registro de clientes nuevos
- Búsqueda de habitaciones por fechas (sin cruces con otras reservas)
- Reserva temporal con la habitación bloqueada mientras se paga
- Pantalla de pago con **QR dinámico**, monto y **temporizador de 15:00**
- Pago desde el QR (pantalla de pago simulada tipo Yape)
- Envío de comprobante (JPG, PNG o PDF) como alternativa
- Webhook de **BotPagos** que notifica a recepción
- Panel de conciliación para validar o rechazar pagos (se actualiza cada 5 s)
- Comprobante formal imprimible con sello de pagado

## 🛠️ Tecnologías

- PHP 8.2 y Laravel 11
- MySQL / MariaDB
- Blade + Bootstrap 5
- JavaScript (temporizador, QR y actualización automática)
- XAMPP para el entorno local

## ✅ Requisitos

- PHP 8.2 o superior
- Composer
- XAMPP (Apache + MySQL) o similar
- Git

## 🚀 Instalación

1. Clonar el repositorio:

   ```bash
   git clone https://github.com/chepsito20081/hotel-cataga.git
   cd hotel-cataga
   ```

2. Instalar dependencias:

   ```bash
   composer install
   ```

3. Crear el archivo de entorno y la clave de la app:

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. Crear la base de datos vacía `hotel_db` en phpMyAdmin (cotejamiento `utf8mb4_unicode_ci`).

5. Configurar el `.env`:

   ```env
   APP_TIMEZONE=America/Lima
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=hotel_db
   DB_USERNAME=root
   DB_PASSWORD=
   SESSION_DRIVER=file
   BOT_TOKEN=CLAVE_SECRETA_HOTEL_CATAGA
   ```

6. Crear las tablas y cargar los datos de prueba:

   ```bash
   php artisan migrate --seed
   ```

7. Levantar el servidor:

   ```bash
   php artisan serve
   ```

   Abrir `http://127.0.0.1:8000`.

## 👤 Usuarios de prueba

Todos usan la clave **`123456`**.

| Perfil | Correo |
|---|---|
| Cliente | `juan@gmail.com` |
| Cliente | `maria@gmail.com` |
| Recepcionista | `recep01@hotelcataga.pe` |
| Recepcionista | `recep02@hotelcataga.pe` |

El seeder también crea 6 habitaciones: 2 Simples, 2 Dobles y 2 Suites Presidenciales.

## 🔄 Flujo del sistema

1. El **cliente** inicia sesión y elige las fechas de check-in y check-out.
2. Elige una habitación libre y presiona **Reservar** (reserva `Temporal`).
3. Se genera el pago con un **QR único** y un reloj de 15:00.
4. El cliente paga escaneando el QR (o sube su comprobante).
5. BotPagos notifica el pago y la reserva pasa a `Pendiente de validacion`.
6. La **recepcionista** revisa el pago en el panel y presiona **Validar** o **Rechazar**.
7. Si se valida: pago `Pagado`, reserva `Confirmada` y habitación `Reservada`. El cliente descarga su comprobante.
8. Si el reloj llega a 00:00 sin pago: pago `Vencido`, reserva `Liberada` y habitación `Disponible`.

## 📱 Probar el pago con el celular

Para que el celular pueda abrir el enlace del QR, debe estar en el mismo WiFi:

```bash
php artisan serve --host=0.0.0.0
```

Abrir el sistema en la laptop con la IP local (ejemplo `http://192.168.1.3:8000`, la IP se ve con `ipconfig`) y no con `127.0.0.1`. Si Windows pregunta por el firewall, permitir el acceso en redes privadas.

Sin celular, el botón **Abrir enlace de pago** de la pantalla del QR hace lo mismo.

## 🤖 Simulador de BotPagos

En `http://127.0.0.1:8000/simulador-bot` se puede enviar la notificación de pago de un QR vigente, tal como lo haría el bot real.

El webhook es `POST /api/webhook-bot` y recibe:

```json
{
  "token_bot": "CLAVE_SECRETA_HOTEL_CATAGA",
  "codigoQR": "CATAGA-RES-1-...",
  "monto": 1680.00,
  "nroOperacion": "98765432"
}
```

| Caso | Respuesta |
|---|---|
| Token inválido | 401 (se registra una alerta de seguridad) |
| QR no encontrado | 404 |
| QR vencido o pago ya procesado | 409 |
| Monto distinto al del pago | 422 |
| Todo correcto | 200 |

## 🔒 Seguridad aplicada

- Consultas con Eloquent (consultas preparadas), protege contra inyección SQL
- Blade escapa las salidas, protege contra XSS
- Contraseñas con hash (`Hash::make` / `Hash::check`)
- Bloqueo de 15 minutos tras 5 intentos fallidos de login
- Mensaje genérico "Credenciales inválidas"
- Control de acceso por rol con un middleware (`rol:cliente` / `rol:recepcionista`)
- Protección CSRF en todos los formularios
- Validación de fechas: no se permiten 0 noches ni fechas pasadas
- Validación de cruce de fechas entre reservas activas
- Comprobantes guardados fuera de `public` y validados por tipo y tamaño
- Webhook con token, QR vigente y monto exacto

## 🗂️ Estructura principal

```
app/
├── Http/Controllers/
│   ├── AuthController.php         # Login, registro y logout
│   ├── ReservaController.php      # Búsqueda y reserva temporal
│   ├── PagoController.php         # QR, temporizador y comprobante
│   ├── PagoSimuladoController.php # Pantalla de pago a la que lleva el QR
│   ├── RecepcionController.php    # Conciliación de pagos
│   └── BotController.php          # Webhook y simulador de BotPagos
├── Http/Middleware/RolMiddleware.php
└── Models/                        # Cliente, Recepcionista, Habitacion, Reserva, Pago
database/
├── migrations/                    # 5 tablas del modelo relacional
└── seeders/DatabaseSeeder.php
resources/views/                   # auth, cliente, recepcion, bot, layouts
routes/web.php
```

## 🗄️ Modelo de datos

`recepcionista`, `cliente`, `habitacion`, `reserva` y `pago`, relacionadas así:

- Un cliente tiene muchas reservas.
- Una habitación aparece en muchas reservas.
- Una reserva tiene un pago.
- Un pago es validado por una recepcionista.

## 👨‍💻 Autor

Proyecto académico, Semana 15.
Desarrollado por **Xavi** ([@chepsito20081](https://github.com/chepsito20081)).
