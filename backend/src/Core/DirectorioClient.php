<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Cliente del directorio de empresas (Supabase `vista_directorio`) y de la
 * API de RUC de apis.net.pe, usados por el módulo Ficha de asociado.
 * Las credenciales viven en `.env` (SUPABASE_URL, SUPABASE_API_KEY,
 * APIS_NET_TOKEN); nunca se exponen al frontend.
 */
final class DirectorioClient
{
    private const SUPABASE_TABLE = 'vista_directorio';

    /** Comités gremiales: el id del directorio es 1-based (índice del arreglo). */
    private const COMITES = [
        'Automotriz',
        'Banca, Seguros y AFPs',
        'Comercio',
        'Construcción',
        'Minería',
        'Pequeña Empresa',
        'Producción',
        'Servicios',
        'Agropecuario',
        'Comercio Exterior',
        'Turismo',
    ];

    /** Subcomités: el id del directorio es la clave del arreglo. */
    private const SUBCOMITES = [
        1 => 'Accesorios',
        2 => 'Diversos',
        3 => 'Fondos Colectivos',
        4 => 'Vehículos Mayores',
        5 => 'Vehículos Menores',
        6 => 'Administradoras de Fondos de Pensiones',
        7 => 'Compañías de Seguros',
        8 => 'Corredores de Seguros',
        9 => 'Instituciones Financieras y de Crédito',
        10 => 'Mayorista',
        11 => 'Minorista',
        12 => 'Turismo',
        13 => 'Constructora',
        14 => 'Inmobiliaria',
        15 => 'Proveedores de Construcción',
        16 => 'Mineras',
        17 => 'Proveedores de Mineria',
        18 => 'Alimentos Bebidas e Insumos',
        19 => 'Estructuras Metálicas Madera y Concreto',
        20 => 'Micro Finanzas',
        21 => 'Textil Calzado y Joyeria',
        22 => 'Comercio Exterior',
        23 => 'Industriales',
        24 => 'Consultorías asesorías y capacitaciones',
        25 => 'Educación',
        26 => 'Jurídicos y Notarias',
        27 => 'Salud',
        28 => 'Servicios Generales',
        29 => 'Tecnologías de Información y Comunicaciones',
        30 => 'Transportes',
        31 => 'Marketing',
        32 => 'RRHH y seguridad patrimonial',
        33 => 'Agroindustrial',
        34 => 'Agropecuario',
    ];

    /**
     * Lista de empresas para el select: razón social + RUC.
     *
     * @return array<int, array{razon_social: string, ruc: string}>
     */
    public function empresas(): array
    {
        $rows = $this->supabaseGet(
            '?select=razon_comercial,razon_social,documento'
            . '&order=razon_comercial.asc&limit=10000'
        );

        $empresas = [];
        foreach ($rows as $row) {
            $razon = trim((string) ($row['razon_comercial'] ?? $row['razon_social'] ?? ''));
            $ruc = trim((string) ($row['documento'] ?? ''));
            if ($razon === '' || $ruc === '') {
                continue;
            }
            $empresas[] = ['razon_social' => $razon, 'ruc' => $ruc];
        }

        return $empresas;
    }

    /**
     * Datos de la ficha por RUC: directorio (Supabase) + razón social SUNAT
     * (apis.net.pe, con respaldo al nombre del directorio).
     * `null` si el RUC no existe en el directorio.
     *
     * @return array<string, string>|null
     */
    public function datosPorRuc(string $ruc): ?array
    {
        $rows = $this->supabaseGet(
            '?documento=eq.' . rawurlencode($ruc)
            . '&select=razon_comercial,razon_social,dir_corres,telefono,pagina_web,'
            . 'ingreso,sector_ec,comite1,comite2,scomite1,scomite2,scomite3,scomite4'
            . '&limit=1'
        );

        if ($rows === []) {
            return null;
        }

        $row = $rows[0];
        $razonDirectorio = trim((string) ($row['razon_social'] ?? $row['razon_comercial'] ?? ''));
        $razonSunat = $this->nombreSunat($ruc);

        return [
            'ruc' => $ruc,
            'razon_social' => $razonSunat ?? ($razonDirectorio !== '' ? $razonDirectorio : '—'),
            'direccion' => (string) ($row['dir_corres'] ?? ''),
            'telefono' => (string) ($row['telefono'] ?? ''),
            'pagina_web' => (string) ($row['pagina_web'] ?? ''),
            'ingreso' => (string) ($row['ingreso'] ?? ''),
            'sector' => (string) ($row['sector_ec'] ?? ''),
            'comite1' => self::comiteNombre($row['comite1'] ?? null),
            'comite2' => self::comiteNombre($row['comite2'] ?? null),
            'subcomite1' => self::subcomiteNombre($row['scomite1'] ?? null),
            'subcomite2' => self::subcomiteNombre($row['scomite2'] ?? null),
            'subcomite3' => self::subcomiteNombre($row['scomite3'] ?? null),
            'subcomite4' => self::subcomiteNombre($row['scomite4'] ?? null),
        ];
    }

    /**
     * GET a la vista del directorio. Lanza 502 si Supabase no responde.
     *
     * @return array<int, array<string, mixed>>
     */
    private function supabaseGet(string $query): array
    {
        $baseUrl = Env::get('SUPABASE_URL');
        $apiKey = Env::get('SUPABASE_API_KEY');
        if ($baseUrl === null || $baseUrl === '' || $apiKey === null || $apiKey === '') {
            error_log('DirectorioClient: falta SUPABASE_URL o SUPABASE_API_KEY en .env');
            throw new HttpException(502, 'El directorio de empresas no está configurado en el servidor.');
        }

        $url = rtrim($baseUrl, '/') . '/rest/v1/' . self::SUPABASE_TABLE . $query;

        $response = $this->get($url, [
            'apikey: ' . $apiKey,
            'Authorization: Bearer ' . $apiKey,
        ]);

        $data = json_decode($response, true);
        if (!is_array($data)) {
            error_log('DirectorioClient: respuesta no JSON de Supabase para ' . $url);
            throw new HttpException(502, 'El directorio de empresas no respondió correctamente.');
        }

        /** @var array<int, array<string, mixed>> $data */
        return $data;
    }

    /** Razón social SUNAT vía apis.net.pe; `null` si la API no está disponible. */
    private function nombreSunat(string $ruc): ?string
    {
        $token = (string) Env::get('APIS_NET_TOKEN');
        if ($token === '') {
            return null;
        }

        try {
            $response = $this->get(
                'https://api.apis.net.pe/v1/ruc?numero=' . rawurlencode($ruc),
                [
                    'Referer: http://apis.net.pe/api-ruc',
                    'Authorization: Bearer ' . $token,
                ]
            );
        } catch (HttpException) {
            return null; // Respaldo: el nombre del directorio.
        }

        $data = json_decode($response, true);
        $nombre = is_array($data) ? trim((string) ($data['nombre'] ?? '')) : '';

        return $nombre !== '' ? $nombre : null;
    }

    /**
     * GET con timeout; cualquier fallo se registra en el log del servidor.
     *
     * @param array<int, string> $headers
     */
    private function get(string $url, array $headers): string
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_FOLLOWLOCATION => true,
        ]);

        $body = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($body === false || $status < 200 || $status >= 300) {
            error_log('DirectorioClient: GET falló (status ' . $status . ', ' . $error . ') — ' . $url);
            throw new HttpException(502, 'No se pudo consultar el directorio de empresas. Intente de nuevo.');
        }

        return (string) $body;
    }

    /** Ids vacíos o fuera de catálogo se muestran con guion (como el legacy). */
    public static function comiteNombre(mixed $id): string
    {
        $index = is_numeric($id) ? (int) $id : 0;

        return self::COMITES[$index - 1] ?? '-';
    }

    public static function subcomiteNombre(mixed $id): string
    {
        $key = is_numeric($id) ? (int) $id : 0;

        return self::SUBCOMITES[$key] ?? '-';
    }
}
