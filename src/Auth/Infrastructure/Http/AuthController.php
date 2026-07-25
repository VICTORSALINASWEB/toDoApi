<?php

namespace App\Auth\Infrastructure\Http;

use App\Auth\Application\Command\RegistrarUsuarioCommand;
use App\Auth\Application\Command\RegistrarUsuarioHandler;
use App\Auth\Application\Query\LoginQuery;
use App\Auth\Application\Query\LoginHandler;
use App\Auth\Infrastructure\Persistence\MySqlUsuarioRepository;
use App\Shared\Http\JsonResponse;

final class AuthController
{
    public function register(?int $idUsuario = null): void
    {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];

        if (empty($body['usuario']) || empty($body['contrasena'])) {
            JsonResponse::error('Usuario y contraseña son requeridos', 422);
            return;
        }

        $command = new RegistrarUsuarioCommand(
            usuario: trim($body['usuario']),
            contrasenaPlana: $body['contrasena'],
        );

        try {
            $handler = new RegistrarUsuarioHandler(new MySqlUsuarioRepository());
            $usuario = $handler->handle($command);

            JsonResponse::success(
                ['obtUsuario' => $usuario->toArray()],
                'Usuario registrado correctamente',
                201
            );
        } catch (\InvalidArgumentException $e) {
            JsonResponse::error($e->getMessage(), 422);
        } catch (\DomainException $e) {
            JsonResponse::error($e->getMessage(), 409);
        }
    }

    public function login(?int $idUsuario = null): void
    {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];

        if (empty($body['usuario']) || empty($body['contrasena'])) {
            JsonResponse::error('Usuario y contraseña son requeridos', 422);
            return;
        }

        $query = new LoginQuery(
            usuario: trim($body['usuario']),
            contrasenaPlana: $body['contrasena'],
        );

        try {
            $handler = new LoginHandler(new MySqlUsuarioRepository());
            $resultado = $handler->handle($query);

            JsonResponse::success([
                'token' => $resultado['token'],
                'expiraEn' => $resultado['expiraEn'],
                'obtUsuario' => $resultado['usuario']->toArray(),
            ], 'Inicio de sesión correcto', 200);
        } catch (\DomainException $e) {
            JsonResponse::error($e->getMessage(), 401);
        }
    }
}
