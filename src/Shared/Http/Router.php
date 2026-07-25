<?php

namespace App\Shared\Http;

use App\Shared\Middleware\JwtMiddleware;

final class Router
{
    private array $routes = [];

    public function add(string $metodo, string $ruta, array $accion, bool $protegida = false): void
    {
        $this->routes[] = compact('metodo', 'ruta', 'accion', 'protegida');
    }

    public function run(): void
    {
        $metodoActual = $_SERVER['REQUEST_METHOD'];
        $uriActual = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        foreach ($this->routes as $route) {
            $patron = preg_replace('/\{[a-zA-Z]+\}/', '([^/]+)', $route['ruta']);
            $patron = '#^' . $patron . '$#';

            if ($route['metodo'] !== $metodoActual || !preg_match($patron, $uriActual, $matches)) {
                continue;
            }

            array_shift($matches);
            $parametros = array_map(fn($m) => is_numeric($m) ? (int) $m : $m, $matches);

            $idUsuario = null;

            if ($route['protegida']) {
                $idUsuario = (new JwtMiddleware())->handle();

                if ($idUsuario === null) {
                    JsonResponse::error('Token inválido o no proporcionado', 401);
                    return;
                }
            }

            [$controller, $method] = $route['accion'];
            $instancia = new $controller();

            try {
                $instancia->$method(...$parametros, idUsuario: $idUsuario);
            } catch (\InvalidArgumentException $e) {
                JsonResponse::error($e->getMessage(), 422);
            } catch (\DomainException $e) {
                JsonResponse::error($e->getMessage(), 409);
            } catch (\Throwable $e) {
                JsonResponse::error('Error interno: ' . $e->getMessage(), 500);
            }

            return;
        }

        JsonResponse::error('Ruta no encontrada', 404);
    }
}
