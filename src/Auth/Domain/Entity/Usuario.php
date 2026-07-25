<?php

namespace App\Auth\Domain\Entity;

final class Usuario
{
    public function __construct(
        private ?int $id,
        private string $usuario,
        private string $contrasenaHash,
        private ?string $fechaCreacion = null,
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsuario(): string
    {
        return $this->usuario;
    }

    public function getContrasenaHash(): string
    {
        return $this->contrasenaHash;
    }

    public function getFechaCreacion(): ?string
    {
        return $this->fechaCreacion;
    }

    public function verificarContrasena(string $contrasenaPlana): bool
    {
        return password_verify($contrasenaPlana, $this->contrasenaHash);
    }

    public function toArray(): array
    {
        return [
            'iIdUsuario' => $this->id,
            'vUsuario' => $this->usuario,
            'dtFechaCreacion' => $this->fechaCreacion,
        ];
    }
}
