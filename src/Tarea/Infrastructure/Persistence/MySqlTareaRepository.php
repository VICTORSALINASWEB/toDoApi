<?php

namespace App\Tarea\Infrastructure\Persistence;

use App\Tarea\Domain\Entity\Tarea;
use App\Tarea\Domain\Repository\TareaRepositoryInterface;
use App\Shared\Config\Database;
use PDOException;

final class MySqlTareaRepository implements TareaRepositoryInterface
{
    public function guardar(
        ?int $idTarea,
        int $idUsuario,
        string $titulo,
        ?string $descripcion,
        int $prioridad
    ): Tarea {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('CALL sp_ManTarea(:idTarea, :idUsuario, :titulo, :descripcion, :prioridad)');

        try {
            $stmt->execute([
                'idTarea' => $idTarea,
                'idUsuario' => $idUsuario,
                'titulo' => $titulo,
                'descripcion' => $descripcion,
                'prioridad' => $prioridad,
            ]);

            $row = $stmt->fetch();
            $stmt->closeCursor();
        } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'no existe o no pertenece')) {
                throw new \DomainException('La tarea no existe o no pertenece al usuario');
            }
            throw $e;
        }

        return $this->mapearFila($row);
    }

    public function marcarCompletada(int $idTarea, int $idUsuario, bool $completada): Tarea
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('CALL sp_ActTareaCompletado(:idTarea, :idUsuario, :completada)');

        try {
            $stmt->execute([
                'idTarea' => $idTarea,
                'idUsuario' => $idUsuario,
                'completada' => $completada ? 1 : 0,
            ]);

            $row = $stmt->fetch();
            $stmt->closeCursor();
        } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'no existe o no pertenece')) {
                throw new \DomainException('La tarea no existe o no pertenece al usuario');
            }
            throw $e;
        }

        return $this->mapearFila($row);
    }

    public function eliminar(int $idTarea, int $idUsuario): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('CALL sp_EliminarTarea(:idTarea, :idUsuario)');

        try {
            $stmt->execute([
                'idTarea' => $idTarea,
                'idUsuario' => $idUsuario,
            ]);
            $stmt->closeCursor();
        } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'no existe o no pertenece')) {
                throw new \DomainException('La tarea no existe o no pertenece al usuario');
            }
            throw $e;
        }
    }

    public function listarPorUsuario(int $idUsuario): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('CALL sp_ListarTareaUsuario(:idUsuario)');
        $stmt->execute(['idUsuario' => $idUsuario]);

        $filas = $stmt->fetchAll();
        $stmt->closeCursor();

        return array_map(fn($row) => $this->mapearFila($row), $filas);
    }

    public function obtenerPorUsuario(int $idTarea, int $idUsuario): ?Tarea
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('CALL sp_ObtenerTareaUsuario(:idTarea, :idUsuario)');
        $stmt->execute([
            'idTarea' => $idTarea,
            'idUsuario' => $idUsuario,
        ]);

        $row = $stmt->fetch();
        $stmt->closeCursor();

        return $row ? $this->mapearFila($row) : null;
    }

    private function mapearFila(array $row): Tarea
    {
        return new Tarea(
            id: (int) $row['iIdTarea'],
            idUsuario: (int) $row['iIdUsuario'],
            titulo: $row['vTitulo'],
            descripcion: $row['vDescripcion'],
            completada: (bool) $row['bCompletada'],
            prioridad: (int) $row['iPrioridad'],
            fechaCreacion: $row['dtFechaCreacion'],
            fechaModificacion: $row['dtFechaModificacion'],
        );
    }
}
