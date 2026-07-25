<?php

namespace App\Auth\Application\Query;

use App\Auth\Domain\Entity\Usuario;
use App\Auth\Domain\Repository\UsuarioRepositoryInterface;
use Firebase\JWT\JWT;

final class LoginHandler
{
    public function __construct(
        private UsuarioRepositoryInterface $repository
    ) {}

    /**
     * @return array{token: string, expiraEn: int, usuario: Usuario}
     */
    public function handle(LoginQuery $query): array
    {
        $usuario = $this->repository->buscarPorUsuario($query->usuario);

        if (!$usuario || !$usuario->verificarContrasena($query->contrasenaPlana)) {
            throw new \DomainException('Usuario o contraseña incorrectos');
        }

        $expiracion = (int) ($_ENV['JWT_EXPIRATION'] ?? 3600);
        $ahora = time();

        $payload = [
            'sub' => $usuario->getId(),
            'usuario' => $usuario->getUsuario(),
            'iat' => $ahora,
            'exp' => $ahora + $expiracion,
        ];

        $token = JWT::encode($payload, $_ENV['JWT_SECRET'], 'HS256');

        return [
            'token' => $token,
            'expiraEn' => $expiracion,
            'usuario' => $usuario,
        ];
    }
}
