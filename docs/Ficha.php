<?php namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UsuariosAppModel;
use App\Libraries\M_pdf;

class Ficha extends BaseController
{ 
    public function index()
	{
		if($this->session->get('login')){
            $data = array('socios' => $this->viewEnterprise());
 			return $prensa = view('header').view('ficha/formulario', $data).view('footer');
        }else{
			return view('login');
		}   
    }

    public function viewEnterprise(){
        $baseUrl = 'https://orttecwoxhisbwttgrnk.supabase.co/rest/v1/vista_directorio?select=razon_comercial';
        $apikey = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im9ydHRlY3dveGhpc2J3dHRncm5rIiwicm9sZSI6ImFub24iLCJpYXQiOjE2OTkyMzI1NzcsImV4cCI6MjAxNDgwODU3N30.zzf908rnGe52gxu6vfl7i0fQaHY-u3qT37w1jm8zw6c';
    
        $headers = [
            "apikey: $apikey",
            "Authorization: Bearer $apikey"
        ];
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $baseUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $response = curl_exec($ch);
        curl_close($ch);
    
        $data = json_decode($response, true);
    
        $enterprises = [];
        if (is_array($data)) {
            foreach ($data as $item) {
                $enterprises[] = [
                    'razon_social' => $item['razon_comercial'] ?? null
                ];
            }
        }
    
        return $enterprises;
    }

    public function printEnterprise() {
        $razon = $this->request->getPost('empresa');
        $ruc = $this->request->getPost('ruc');
        $representante = $this->request->getPost('representante');
    
        $url = 'https://orttecwoxhisbwttgrnk.supabase.co/rest/v1/vista_directorio?documento=eq.' . $ruc . '&select=razon_comercial,sector_ec,dir_corres,telefono,ingreso,comite1,comite2,scomite1,scomite2,scomite3,scomite4';
        $apikey = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im9ydHRlY3dveGhpc2J3dHRncm5rIiwicm9sZSI6ImFub24iLCJpYXQiOjE2OTkyMzI1NzcsImV4cCI6MjAxNDgwODU3N30.zzf908rnGe52gxu6vfl7i0fQaHY-u3qT37w1jm8zw6c';
    
        $headers = [
            "apikey: $apikey",
            "Authorization: Bearer $apikey"
        ];
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $response = curl_exec($ch);
        curl_close($ch);
    
        $result = json_decode($response, true);
    
        if (empty($result)) {
            show_error('Empresa no encontrada en Supabase con el RUC: ' . $ruc, 404);
            return;
        }
    
        $empresa = $result[0]; // solo uno porque buscamos por RUC
    
        $arrDatos = [
            'razon' => $this->getRazonSocial($ruc),
            'sector' => $empresa['sector_ec'] ?? '',
            'direccion' => $empresa['dir_corres'] ?? '',
            'telefono' => $empresa['telefono'] ?? '',
            'ingreso' => $empresa['ingreso'] ?? '',
            'ruc' => $ruc,
            'representante' => $representante,
            'comite1' => $this->getComite($empresa['comite1'] ?? null),
            'comite2' => $this->getComite($empresa['comite2'] ?? null),
            'scomite1' => $this->getSubComite($empresa['scomite1'] ?? null),
            'scomite2' => $this->getSubComite($empresa['scomite2'] ?? null),
            'scomite3' => $this->getSubComite($empresa['scomite3'] ?? null),
            'scomite4' => $this->getSubComite($empresa['scomite4'] ?? null)
        ];
        
        // echo json_encode($empresa);
    
        echo view('ficha/impresion', $arrDatos);
        echo view('footer');
    }


    public function getRazonSocial($ruc){
        // Datos
        $token = 'apis-token-1.aTSI1U7KEuT-6bbbCguH-4Y8TI6KS73N';
        // $ruc = '10460278975';

        // Iniciar llamada a API
        $curl = curl_init();

        // Buscar ruc sunat
        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://api.apis.net.pe/v1/ruc?numero=' . $ruc,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'Referer: http://apis.net.pe/api-ruc',
            'Authorization: Bearer ' . $token
        ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        // Datos de empresas según padron reducido
        $empresa = json_decode($response);
        return $empresa->nombre;
    }

    public function getComite($id){
        $comites = ['Automotriz','Banca, Seguros y AFPs','Comercio','Construcción','Minería','Pequeña Empresa','Producción','Servicios','Agropecuario','Comercio Exterior','Turismo'];
        if($id == ""){
            return "-";
        }
        return $comites[$id - 1];
    }

    public function getSubComite($id){
        $comites = array(
            '1' => 'Accesorios',
            '2' => 'Diversos',
            '3' => 'Fondos Colectivos',
            '4' => 'Vehículos Mayores',
            '5' => 'Vehículos Menores',
            '6' => 'Administradoras de Fondos de Pensiones',
            '7' => 'Compañías de Seguros',
            '8' => 'Corredores de Seguros',
            '9' => 'Instituciones Financieras y de Crédito',
            '10' => 'Mayorista',
            '11' => 'Minorista',
            '12' => 'Turismo',
            '13' => 'Constructora',
            '14' => 'Inmobiliaria',
            '15' => 'Proveedores de Construcción',
            '16' => 'Mineras',
            '17' => 'Proveedores de Mineria',
            '18' => 'Alimentos Bebidas e Insumos',
            '19' => 'Estructuras Metálicas Madera y Concreto',
            '20' => 'Micro Finanzas',
            '21' => 'Textil Calzado y Joyeria',
            '22' => 'Comercio Exterior',
            '23' => 'Industriales',
            '24' => 'Consultorías asesorías y capacitaciones',
            '25' => 'Educación',
            '26' => 'Jurídicos y Notarias',
            '27' => 'Salud',
            '28' => 'Servicios Generales',
            '29' => 'Tecnologías de Información y Comunicaciones',
            '30' => 'Transportes',
            '31' => 'Marketing',
            '32' => 'RRHH y seguridad patrimonial',
            '33' => 'Agroindustrial',
            '34' => 'Agropecuario'
        );

        if($id == ""){
            return "-";
        }
        return $comites[$id];
    }
}