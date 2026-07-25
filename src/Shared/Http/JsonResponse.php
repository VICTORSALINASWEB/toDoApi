<?php

namespace App\Shared\Http;

final class JsonResponse
{
    /**
     * @param array $oData Datos de negocio, ej: ['obtUsuario' => [...]], ['aTarea' => [...]], ['obtTarea' => [...]]
     */
    public static function success(array $oData = [], ?string $mensaje = null, int $status = 200): void
    {
        http_response_code($status);
        echo json_encode([
            'iStatus' => $status,
            'bSuccess' => true,
            'vMessage' => $mensaje,
            'oData' => empty($oData) ? null : $oData,
        ], JSON_UNESCAPED_UNICODE);
    }

    public static function error(string $mensaje, int $status = 400): void
    {
        http_response_code($status);
        echo json_encode([
            'iStatus' => $status,
            'bSuccess' => false,
            'vMessage' => $mensaje,
            'oData' => null,
        ], JSON_UNESCAPED_UNICODE);
    }
}
