import { api } from '@/lib/api';

/** Opción del select de razón social (directorio de empresas). */
export interface EmpresaOption {
  /** RUC (11 dígitos); es el valor del select y auto-rellena el campo RUC. */
  ruc: string;
  razon_social: string;
}

/** Datos de la ficha resueltos por el backend (directorio + SUNAT). */
export interface FichaDatos {
  ruc: string;
  razon_social: string;
  direccion: string;
  telefono: string;
  pagina_web: string;
  /** Fecha de ingreso al directorio (AAAA-MM-DD). */
  ingreso: string;
  sector: string;
  comite1: string;
  comite2: string;
  subcomite1: string;
  subcomite2: string;
  subcomite3: string;
  subcomite4: string;
}

/** GET /fichas/empresas — razones sociales para el select. */
export async function fetchEmpresas(): Promise<EmpresaOption[]> {
  const { data } = await api.get<{ data: EmpresaOption[] }>('/fichas/empresas');
  return data.data;
}

/** GET /fichas/empresas/{ruc} — datos de la ficha (404 si el RUC no está en el directorio). */
export async function fetchFichaDatos(ruc: string): Promise<FichaDatos> {
  const { data } = await api.get<{ data: FichaDatos }>(
    `/fichas/empresas/${encodeURIComponent(ruc)}`,
  );
  return data.data;
}
