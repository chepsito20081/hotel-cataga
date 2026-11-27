<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BotController;
use App\Http\Controllers\ComprobanteController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PagoSimuladoController;
use App\Http\Controllers\RecepcionController;
use App\Http\Controllers\ReservaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// UI-01 Autenticación
Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/registro', [AuthController::class, 'formRegistro'])->name('registro');
Route::post('/registro', [AuthController::class, 'registro']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Cliente (UI-02, UI-03, UI-04)
Route::middleware('rol:cliente')->prefix('cliente')->name('cliente.')->group(function () {
    Route::get('/buscar', [ReservaController::class, 'buscar'])->name('buscar');
    Route::post('/buscar', [ReservaController::class, 'buscarPost'])->name('buscar.post');
    Route::get('/catalogo', [ReservaController::class, 'catalogo'])->name('catalogo');
    Route::post('/reservar', [ReservaController::class, 'reservar'])->name('reservar');
    Route::get('/pago/{reserva}', [PagoController::class, 'mostrar'])->name('pago');
    Route::get('/pago/{reserva}/estado', [PagoController::class, 'estado'])->name('pago.estado');
    Route::post('/pago/{reserva}/comprobante', [PagoController::class, 'enviarComprobante'])->name('pago.comprobante');
    Route::post('/pago/{reserva}/expirar', [PagoController::class, 'expirar'])->name('pago.expirar');
    Route::get('/mis-reservas', [ReservaController::class, 'misReservas'])->name('reservas');
    Route::get('/comprobante/{reserva}', [ReservaController::class, 'comprobante'])->name('comprobante');
    Route::post('/reservas/{reserva}/cancelar', [ReservaController::class, 'cancelar'])->name('cancelar');
    Route::post('/reservas/{reserva}/reprogramar', [ReservaController::class, 'reprogramar'])->name('reprogramar');
    Route::get('/reembolso/{pago}', [ComprobanteController::class, 'reembolsoCliente'])->name('reembolso.comprobante');
    Route::get('/cargo/{cargo}', [ComprobanteController::class, 'cargoCliente'])->name('cargo.comprobante');
});

// Recepción (UI-05)
Route::middleware('rol:recepcionista')->prefix('recepcion')->name('recepcion.')->group(function () {
    Route::get('/panel', [RecepcionController::class, 'panel'])->name('panel');
    Route::get('/panel/tabla', [RecepcionController::class, 'tabla'])->name('tabla');
    Route::get('/habitaciones', [RecepcionController::class, 'habitaciones'])->name('habitaciones');
    Route::post('/pagos/{pago}/validar', [RecepcionController::class, 'validar'])->name('validar');
    Route::post('/pagos/{pago}/rechazar', [RecepcionController::class, 'rechazar'])->name('rechazar');
    Route::post('/pagos/{pago}/reembolsar', [RecepcionController::class, 'reembolsar'])->name('reembolsar');
    Route::get('/reembolsos/{pago}/comprobante', [ComprobanteController::class, 'reembolsoRecepcion'])->name('reembolso.comprobante');
    Route::get('/cargos', [RecepcionController::class, 'cargos'])->name('cargos');
    Route::post('/reservas/{reserva}/cargos', [RecepcionController::class, 'crearCargo'])->name('cargo.crear');
    Route::post('/cargos/{cargo}/cobrar', [RecepcionController::class, 'cobrarCargo'])->name('cargo.cobrar');
    Route::post('/cargos/{cargo}/anular', [RecepcionController::class, 'anularCargo'])->name('cargo.anular');
    Route::get('/cargos/{cargo}/comprobante', [ComprobanteController::class, 'cargoRecepcion'])->name('cargo.comprobante');
    Route::post('/reservas/{reserva}/cancelar', [RecepcionController::class, 'cancelar'])->name('cancelar');
    Route::post('/reservas/{reserva}/reprogramar', [RecepcionController::class, 'reprogramar'])->name('reprogramar');
    Route::get('/pagos/{pago}/comprobante', [RecepcionController::class, 'verComprobante'])->name('comprobante');
});

// Administrador: gestión de roles
Route::middleware('rol:administrador')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/usuarios', [AdminController::class, 'panel'])->name('panel');
    Route::post('/clientes/{cliente}/promover', [AdminController::class, 'promover'])->name('promover');
    Route::post('/recepcionistas/{recepcionista}/degradar', [AdminController::class, 'degradar'])->name('degradar');
});

// Pantalla de pago a la que lleva el QR (pública, se abre desde el celular)
Route::get('/pagar/{codigo}', [PagoSimuladoController::class, 'mostrar'])->name('pagar');
Route::post('/pagar/{codigo}', [PagoSimuladoController::class, 'confirmar'])->name('pagar.confirmar');

// BotPagos
Route::post('/api/webhook-bot', [BotController::class, 'webhook'])->name('bot.webhook');
Route::get('/simulador-bot', [BotController::class, 'simulador'])->name('bot.simulador');
