import { zodResolver } from '@hookform/resolvers/zod';
import { Loader2 } from 'lucide-react';
import { useState } from 'react';
import { useForm } from 'react-hook-form';
import { toast } from 'sonner';

import { createApiErrorHandler } from '@/components/crud/apiError';
import { Button } from '@/components/ui/button';
import { FormError } from '@/components/ui/form-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select } from '@/components/ui/select';
import { fetchFichaDatos, type FichaDatos } from '@/features/fichas/api';
import { useEmpresas } from '@/features/fichas/hooks';
import { fichaSchema, type FichaInput } from '@/features/fichas/schema';

interface FichaFormProps {
  /** Al generar: datos del directorio + representante ingresado en el formulario. */
  onGenerated: (datos: FichaDatos, representante: string) => void;
}

/** Formulario de la ficha de asociado: razón social, RUC (11 dígitos) y representante. */
export function FichaForm({ onGenerated }: FichaFormProps) {
  const empresasQuery = useEmpresas();
  const [serverError, setServerError] = useState<string | undefined>();

  const {
    register,
    handleSubmit,
    setValue,
    setError,
    formState: { errors, isSubmitting },
  } = useForm<FichaInput>({
    resolver: zodResolver(fichaSchema),
    defaultValues: { empresa: '', ruc: '', representante: '' },
  });

  const empresaField = register('empresa');
  const rucField = register('ruc');
  const handleApiError = createApiErrorHandler<FichaInput>(setError, setServerError);

  const onSubmit = handleSubmit(async (values) => {
    setServerError(undefined);
    try {
      const datos = await fetchFichaDatos(values.ruc);
      onGenerated(datos, values.representante.trim());
      toast.success('Ficha generada. Ya puede imprimirla.');
    } catch (error) {
      handleApiError(error);
    }
  });

  return (
    <form onSubmit={onSubmit} noValidate className="space-y-4">
      <div className="space-y-2">
        <Label htmlFor="ficha-empresa">Seleccione una razón social</Label>
        <Select
          id="ficha-empresa"
          disabled={empresasQuery.isPending}
          aria-invalid={errors.empresa ? true : undefined}
          {...empresaField}
          onChange={(event) => {
            empresaField.onChange(event);
            // El RUC de la empresa elegida se auto-rellena (queda editable).
            setValue('ruc', event.target.value, { shouldValidate: true });
          }}
        >
          <option value="">
            {empresasQuery.isPending ? 'Cargando empresas…' : '— Seleccione —'}
          </option>
          {empresasQuery.data?.map((empresa) => (
            <option key={empresa.ruc} value={empresa.ruc}>
              {empresa.razon_social}
            </option>
          ))}
        </Select>
        <FormError
          message={
            errors.empresa?.message ??
            (empresasQuery.isError
              ? 'No se pudieron cargar las razones sociales. Intente de nuevo.'
              : undefined)
          }
        />
      </div>

      <div className="space-y-2">
        <Label htmlFor="ficha-ruc">Ingrese número de RUC</Label>
        <Input
          id="ficha-ruc"
          inputMode="numeric"
          maxLength={11}
          placeholder="11 dígitos"
          autoComplete="off"
          aria-invalid={errors.ruc ? true : undefined}
          {...rucField}
          onChange={(event) => {
            // Solo dígitos, máximo 11: el valor ya limpio llega a react-hook-form.
            event.target.value = event.target.value.replace(/\D/g, '').slice(0, 11);
            rucField.onChange(event);
          }}
        />
        <FormError message={errors.ruc?.message} />
      </div>

      <div className="space-y-2">
        <Label htmlFor="ficha-representante">Ingrese representante legal</Label>
        <Input
          id="ficha-representante"
          placeholder="Nombre del representante legal"
          autoComplete="off"
          aria-invalid={errors.representante ? true : undefined}
          {...register('representante')}
        />
        <FormError message={errors.representante?.message} />
      </div>

      <FormError message={serverError} />

      <Button type="submit" disabled={isSubmitting}>
        {isSubmitting && <Loader2 className="mr-2 h-4 w-4 animate-spin" />}
        Generar ficha
      </Button>
    </form>
  );
}
