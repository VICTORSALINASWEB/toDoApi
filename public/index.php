<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Shared\Http\Router;
use App\Auth\Infrastructure\Http\AuthController;
use App\Tarea\Infrastructure\Http\TareaController;

// Cargar variables de entorno
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Encabezados generales
header('Content-Type: application/json; charset=utf-8');

// CORS básico (ajustar origen en producción)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$router = new Router();

// ===== Rutas públicas =====
$router->add('POST', '/api/register', [AuthController::class, 'register']);
$router->add('POST', '/api/login', [AuthController::class, 'login']);

// ===== Rutas protegidas con JWT =====
$router->add('GET',    '/api/tasks',            [TareaController::class, 'listar'], protegida: true);
$router->add('GET',    '/api/tasks/{id}',       [TareaController::class, 'obtener'], protegida: true);
$router->add('POST',   '/api/tasks',            [TareaController::class, 'crear'], protegida: true);
$router->add('PUT',    '/api/tasks/{id}',       [TareaController::class, 'actualizar'], protegida: true);
$router->add('PATCH',  '/api/tasks/{id}/completar', [TareaController::class, 'marcarCompletada'], protegida: true);
$router->add('DELETE', '/api/tasks/{id}',       [TareaController::class, 'eliminar'], protegida: true);

$router->run();
