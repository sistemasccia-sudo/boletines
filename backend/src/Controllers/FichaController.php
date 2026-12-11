<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\DirectorioClient;
use App\Core\HttpException;
use App\Core\Request;

/**
 * Ficha de asociado: sirve los datos del directorio de empresas para
 * generar e imprimir la ficha. No guarda nada en la base local.
 */
final class FichaController
{
    private DirectorioClient $directorio;

    public function __construct()
    {
        $this->directorio = new DirectorioClient();
    }

    /** GET /fichas/empresas — opciones del select (razón social + RUC). */
    public function empresas(Request $request): array
    {
        return ['data' => $this->directorio->empresas()];
    }

    /** GET /fichas/empresas/{ruc} — datos de la ficha por RUC (11 dígitos). */
    public function datos(Request $request): array
    {
        $ruc = trim($request->routeParam('ruc'));

        if ($ruc === '') {
            throw new HttpException(422, 'Datos inválidos', ['ruc' => 'El RUC es obligatorio.']);
        }
        if (preg_match('/^\d{11}$/', $ruc) !== 1) {
            throw new HttpException(422, 'Datos inválidos', [
                'ruc' => 'El RUC debe tener exactamente 11 dígitos.',
            ]);
        }

        $datos = $this->directorio->datosPorRuc($ruc);
        if ($datos === null) {
            throw new HttpException(404, 'Empresa no encontrada en el directorio para el RUC ' . $ruc . '.');
        }

        return ['data' => $datos];
    }
}
