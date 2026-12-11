import { IdCard } from 'lucide-react';

import FichaPage from '@/features/fichas/Page';

/** Módulo Ficha de asociado (sección única: formulario e impresión). */
export default function FichaModulePage() {
  return (
    <div className="ficha-page mx-auto w-full max-w-6xl space-y-6 p-4 sm:p-6 print:space-y-0 print:p-0">
      <div className="flex items-center gap-3 print:hidden">
        <div className="flex h-10 w-10 items-center justify-center rounded-lg bg-primary text-primary-foreground">
          <IdCard className="h-5 w-5" aria-hidden="true" />
        </div>
        <h1 className="text-2xl font-semibold tracking-tight">Ficha asociado</h1>
      </div>
      <FichaPage />
    </div>
  );
}
