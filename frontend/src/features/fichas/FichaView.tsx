import { Printer } from 'lucide-react';
import { useEffect, useState, type ChangeEvent } from 'react';

import { Button } from '@/components/ui/button';
import type { FichaDatos } from '@/features/fichas/api';

/** Categorías del directorio (mismas opciones que `docs/impresion.php`). */
const CATEGORIAS = ['1RA A', '1RA B', '1RA C', '2DA', '3RA', '4TA', '5TA', '5TA A', '6TA'];

/** Celdas: métricas de la ficha legacy (Bootstrap `.table`: padding 8px / texto 14px). */
const cell = 'border border-neutral-300 px-2 py-2 align-top break-words';
/** `th` del legacy: negrita y alineado a la izquierda (`th { text-align:left }`). */
const head = `${cell} text-left font-bold`;
/** Banda de sección: equivalente a `class="h4"` del legacy (18px, mayúsculas). */
const section = `${cell} ficha-seccion bg-neutral-100 font-bold uppercase`;
/** Controles: equivalente a `.form-control` (34px de alto, 14px, padding 6/12). */
const control =
  'block h-[34px] w-full rounded-sm border border-neutral-300 bg-white px-3 py-1.5 text-sm leading-5 text-black outline-none focus:border-neutral-400';
/** Área de texto: `.form-control` con `rows` (misma altura que el legacy). */
const field =
  'block w-full rounded-sm border border-neutral-300 bg-white px-3 py-1.5 text-sm leading-5 text-black outline-none focus:border-neutral-400';

interface FichaViewProps {
  datos: FichaDatos;
  /** Representante legal ingresado en el formulario (no viene del directorio). */
  representante: string;
}

/** Campos de la ficha que el usuario puede corregir en el preview. */
interface FichaCampos {
  direccion: string;
  telefono: string;
  pagina_web: string;
  categoria: string;
  ingreso: string;
  sector: string;
  comite1: string;
  comite2: string;
  subcomite1: string;
  subcomite2: string;
  subcomite3: string;
  subcomite4: string;
  observaciones: string;
}

/**
 * Ficha de asociado imprimible (estructura de `docs/impresion.php`).
 * En pantalla ofrece el botón Imprimir y permite corregir los campos
 * (excepto RUC, razón social y representante, que son de solo lectura).
 * Al imprimir (botón o Ctrl+P) solo sale la ficha, a una página A4.
 */
export function FichaView({ datos, representante }: FichaViewProps) {
  const [campos, setCampos] = useState<FichaCampos>({
    direccion: datos.direccion,
    telefono: datos.telefono,
    pagina_web: datos.pagina_web,
    categoria: CATEGORIAS[0],
    ingreso: datos.ingreso,
    sector: datos.sector,
    comite1: datos.comite1,
    comite2: datos.comite2,
    subcomite1: datos.subcomite1,
    subcomite2: datos.subcomite2,
    subcomite3: datos.subcomite3,
    subcomite4: datos.subcomite4,
    observaciones: '',
  });

  const actualizar =
    (clave: keyof FichaCampos) =>
    (event: ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>): void => {
      setCampos((prev) => ({ ...prev, [clave]: event.target.value }));
    };

  // El título del documento no debe aparecer en el encabezado de impresión
  // del navegador (fecha y paginación solo se desactivan en el diálogo).
  useEffect(() => {
    const titulo = document.title;
    const alImprimir = () => {
      document.title = '';
    };
    const alTerminar = () => {
      document.title = titulo;
    };

    window.addEventListener('beforeprint', alImprimir);
    window.addEventListener('afterprint', alTerminar);

    return () => {
      window.removeEventListener('beforeprint', alImprimir);
      window.removeEventListener('afterprint', alTerminar);
      document.title = titulo;
    };
  }, []);

  const valor = (texto: string) => (texto.trim() === '' ? '—' : texto);
  const anioActual = new Date().getFullYear();

  return (
    <div className="ficha-print-outer space-y-3">
      <div className="flex flex-wrap items-center justify-between gap-3 print:hidden">
        <p className="text-sm text-muted-foreground">
          Ficha generada: revise o corrija los campos y luego imprímala (se ajusta a una sola
          página A4).
        </p>
        <Button type="button" onClick={() => window.print()}>
          <Printer className="mr-2 h-4 w-4" />
          Imprimir
        </Button>
      </div>

      <div className="ficha-print rounded-lg border bg-white p-4 text-black shadow-sm sm:p-6">
        <table className="w-full table-fixed border-collapse text-sm leading-5">
          <tbody>
            <tr>
              <td colSpan={4} className={section}>
                Datos generales:
              </td>
            </tr>
            <tr>
              <th className={head}>RUC:</th>
              <td colSpan={3} className={cell}>
                {datos.ruc}
              </td>
            </tr>
            <tr>
              <th className={head}>Razón social:</th>
              <td colSpan={3} className={cell}>
                {valor(datos.razon_social)}
              </td>
            </tr>
            <tr>
              <th className={head}>Dirección:</th>
              <td colSpan={3} className="border border-neutral-300 p-1">
                <textarea
                  aria-label="Dirección"
                  rows={2}
                  value={campos.direccion}
                  onChange={actualizar('direccion')}
                  className={`${field} resize-none`}
                />
              </td>
            </tr>
            <tr>
              <th className={head}>Teléfonos:</th>
              <td className="border border-neutral-300 p-1">
                <input
                  aria-label="Teléfonos"
                  value={campos.telefono}
                  onChange={actualizar('telefono')}
                  className={control}
                />
              </td>
              <th className={head}>Página web:</th>
              <td className="border border-neutral-300 p-1">
                <input
                  aria-label="Página web"
                  value={campos.pagina_web}
                  onChange={actualizar('pagina_web')}
                  className={control}
                />
              </td>
            </tr>
            <tr>
              <th className={head}>Categoría:</th>
              <td className="border border-neutral-300 p-1">
                <select
                  aria-label="Categoría"
                  value={campos.categoria}
                  onChange={actualizar('categoria')}
                  className={control}
                >
                  {CATEGORIAS.map((categoria) => (
                    <option key={categoria} value={categoria}>
                      {categoria}
                    </option>
                  ))}
                </select>
              </td>
              <th className={head}>Fecha de ingreso:</th>
              <td className="border border-neutral-300 p-1">
                <input
                  aria-label="Fecha de ingreso"
                  value={campos.ingreso}
                  onChange={actualizar('ingreso')}
                  className={control}
                />
              </td>
            </tr>
            <tr>
              <td colSpan={4} className={section}>
                Sector económico al que pertenece su actividad:
              </td>
            </tr>
            <tr>
              <th colSpan={4} className={head}>
                Háganos una breve descripción de la actividad que realiza su empresa
              </th>
            </tr>
            <tr>
              <td colSpan={4} className="border border-neutral-300 p-1">
                <textarea
                  aria-label="Descripción de la actividad"
                  rows={2}
                  value={campos.sector}
                  onChange={actualizar('sector')}
                  className={`${field} resize-none`}
                />
              </td>
            </tr>
            <tr>
              <td colSpan={4} className={section}>
                Representante legal
              </td>
            </tr>
            <tr>
              <td colSpan={4} className={`${cell} uppercase`}>
                {valor(representante)}
              </td>
            </tr>
            <tr>
              <td colSpan={2} className={section}>
                Comité gremial 1:
              </td>
              <td colSpan={2} className={section}>
                Comité gremial 2:
              </td>
            </tr>
            <tr>
              <th className={head}>Comité gremial:</th>
              <td className="border border-neutral-300 p-1">
                <input
                  aria-label="Comité gremial 1"
                  value={campos.comite1}
                  onChange={actualizar('comite1')}
                  className={`${control} uppercase`}
                />
              </td>
              <th className={head}>Comité gremial:</th>
              <td className="border border-neutral-300 p-1">
                <input
                  aria-label="Comité gremial 2"
                  value={campos.comite2}
                  onChange={actualizar('comite2')}
                  className={`${control} uppercase`}
                />
              </td>
            </tr>
            <tr>
              <th className={head}>Subcomité gremial:</th>
              <td className="border border-neutral-300 p-1">
                <input
                  aria-label="Subcomité gremial 1"
                  value={campos.subcomite1}
                  onChange={actualizar('subcomite1')}
                  className={`${control} uppercase`}
                />
              </td>
              <th className={head}>Subcomité gremial:</th>
              <td className="border border-neutral-300 p-1">
                <input
                  aria-label="Subcomité gremial 3"
                  value={campos.subcomite3}
                  onChange={actualizar('subcomite3')}
                  className={`${control} uppercase`}
                />
              </td>
            </tr>
            <tr>
              <th className={head} />
              <td className="border border-neutral-300 p-1">
                <input
                  aria-label="Subcomité gremial 2"
                  value={campos.subcomite2}
                  onChange={actualizar('subcomite2')}
                  className={`${control} uppercase`}
                />
              </td>
              <th className={head} />
              <td className="border border-neutral-300 p-1">
                <input
                  aria-label="Subcomité gremial 4"
                  value={campos.subcomite4}
                  onChange={actualizar('subcomite4')}
                  className={`${control} uppercase`}
                />
              </td>
            </tr>
            <tr>
              <td colSpan={4} className={cell}>
                <span className="ficha-seccion font-bold uppercase">Observaciones:</span>
                <textarea
                  aria-label="Observaciones"
                  rows={2}
                  value={campos.observaciones}
                  onChange={actualizar('observaciones')}
                  className={`${field} mt-1 h-24 resize-none`}
                />
              </td>
            </tr>
          </tbody>
        </table>

        <p className="ficha-pie mt-4 border-t border-neutral-300 pt-2 text-center text-[11px] text-neutral-600 print:mt-auto">
          Copyright © 2019 - {anioActual} Cámara de Comercio e Industria de Arequipa
          (https://www.camaraarequipa.org.pe). Todos los derechos reservados.
        </p>
      </div>
    </div>
  );
}
