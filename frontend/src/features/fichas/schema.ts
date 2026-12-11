import { z } from 'zod';

/** Formulario de la ficha de asociado (el RUC debe tener exactamente 11 dígitos). */
export const fichaSchema = z.object({
  /** RUC de la empresa elegida en el select (auto-rellenado, editable). */
  empresa: z.string().min(1, 'Seleccione una razón social.'),
  ruc: z
    .string()
    .min(1, 'El RUC es obligatorio.')
    .regex(/^\d{11}$/, 'El RUC debe tener exactamente 11 dígitos.'),
  representante: z
    .string()
    .trim()
    .min(1, 'Ingrese el representante legal.')
    .max(200, 'El representante legal no debe superar 200 caracteres.'),
});

export type FichaInput = z.infer<typeof fichaSchema>;
