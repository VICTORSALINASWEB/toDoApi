<?php

namespace App\Tarea\Domain\Entity;

final class Tarea
{
    public function __construct(
        private ?int $id,
        private int $idUsuario,
        private string $titulo,
        private ?string $descripcion,
        private bool $completada,
        private int $prioridad,
        private ?string $fechaCreacion = null,
        private ?string $fechaModificacion = null,
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getIdUsuario(): int { return $this->idUsuario; }
    public function getTitulo(): string { return $this->titulo; }
    public function getDescripcion(): ?string { return $this->descripcion; }
    public function isCompletada(): bool { return $this->completada; }
    public function getPrioridad(): int { return $this->prioridad; }
    public function getFechaCreacion(): ?string { return $this->fechaCreacion; }
    public function getFechaModificacion(): ?string { return $this->fechaModificacion; }

    public function toArray(): array
    {
        return [
            'iIdTarea' => $this->id,
            'iIdUsuario' => $this->idUsuario,
            'vTitulo' => $this->titulo,
            'vDescripcion' => $this->descripcion,
            'bCompletada' => $this->completada,
            'iPrioridad' => $this->prioridad,
            'dtFechaCreacion' => $this->fechaCreacion,
            'dtFechaModificacion' => $this->fechaModificacion,
        ];
    }
}
