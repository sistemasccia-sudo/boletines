import { useQuery } from '@tanstack/react-query';

import { fetchEmpresas } from '@/features/fichas/api';

/** Select de razones sociales (directorio de empresas). */
export function useEmpresas() {
  return useQuery({
    queryKey: ['fichas', 'empresas'],
    queryFn: fetchEmpresas,
    staleTime: 5 * 60_000,
  });
}
