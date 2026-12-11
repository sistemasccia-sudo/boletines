import { useState } from 'react';

import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from '@/components/ui/card';
import type { FichaDatos } from '@/features/fichas/api';
import { FichaForm } from '@/features/fichas/Form';
import { FichaView } from '@/features/fichas/FichaView';

/** Ficha de asociado: formulario + ficha generada lista para imprimir. */
export default function FichaPage() {
  const [ficha, setFicha] = useState<{ datos: FichaDatos; representante: string } | null>(null);

  return (
    <div className="space-y-6 print:space-y-0">
      <Card className="print:hidden">
        <CardHeader>
          <CardTitle>Generar ficha</CardTitle>
          <CardDescription>
            Seleccione la razón social, verifique el RUC (11 dígitos) e ingrese el representante
            legal.
          </CardDescription>
        </CardHeader>
        <CardContent>
          <FichaForm onGenerated={(datos, representante) => setFicha({ datos, representante })} />
        </CardContent>
      </Card>

      {ficha && (
        <FichaView
          key={ficha.datos.ruc}
          datos={ficha.datos}
          representante={ficha.representante}
        />
      )}
    </div>
  );
}
