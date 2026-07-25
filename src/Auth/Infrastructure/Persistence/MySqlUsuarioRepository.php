<?php

namespace App\Auth\Infrastructure\Persistence;

use App\Auth\Domain\Entity\Usuario;
use App\Auth\Domain\Repository\UsuarioRepositoryInterface;
use App\Shared\Config\Database;
use PDO;
use PDOException;

final class MySqlUsuarioRepository implements UsuarioRepositoryInterface
{
    public function registrar(string $usuario, string $contrasenaHash): Usuario
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('CALL sp_registrarUsuario(:usuario, :contrasena)');

        try {
            $stmt->execute([
                'usuario' => $usuario,
                'contrasena' => $contrasenaHash,
            ]);

            $row = $stmt->fetch();
            $stmt->closeCursor();
        } catch (PDOException $e) {
            // El SP lanza SIGNAL '45000' cuando el usuario ya existe
            if ($e->getCode() === '45000' || str_contains($e->getMessage(), 'ya existe')) {
                throw new \DomainException('El nombre de usuario ya existe');
            }
            throw $e;
        }

        return new Usuario(
            id: (int) $row['iIdUsuario'],
            usuario: $row['vUsuario'],
            contrasenaHash: $contrasenaHash,
            fechaCreacion: $row['dtFechaCreacion'],
        );
    }

    public function buscarPorUsuario(string $usuario): ?Usuario
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('CALL sp_loguearse(:usuario)');
        $stmt->execute(['usuario' => $usuario]);

        $row = $stmt->fetch();
        $stmt->closeCursor();

        if (!$row) {
            return null;
        }

        return new Usuario(
            id: (int) $row['iIdUsuario'],
            usuario: $row['vUsuario'],
            contrasenaHash: $row['vContrasena'],
            fechaCreacion: $row['dtFechaCreacion'],
        );
    }
}
