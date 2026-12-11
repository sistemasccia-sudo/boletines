# Frontend · Boletín (SPA)

SPA en React 18 + Vite + TypeScript. Ver el `README.md` de la raíz para requisitos,
estructura del proyecto y despliegue.

```bash
npm install
npm run dev      # http://localhost:5173
npm run build    # genera dist/
npm run lint
npm run test
```

Configuración en `.env`:

```
VITE_API_BASE_URL=https://backendboletin.cciarequipa.org/api/v1
```

## Subida de imágenes

Todo el código de subida vive en **`src/lib/upload.ts`** (único punto de acceso)
y en el componente **`src/components/ImageUpload/ImageUpload.tsx`**.

- `uploadImage(file, contexto)` envía `POST /uploads` como `multipart/form-data`
  con los campos `archivo` (el archivo) y `contexto`.
- `contexto` ∈ `editor | noticias | articulos | portadas` (define el ancho máximo
  de la imagen en el servidor).
- `uploadEditorImage(file)` es el atajo que usa el editor TipTap: sube y devuelve
  la URL para insertar en el HTML.
- Formatos aceptados: **JPG, PNG y WebP** (validados en el cliente y, de nuevo,
  en el backend por MIME real). Tamaño máximo: **10 MB**.
- El backend convierte todo a **WebP**, redimensiona y genera la miniatura; la
  respuesta es `{ path, thumb_path, url, thumb_url }`.

### Errores que puede devolver la API

| Código | Mensaje típico | Causa |
|---|---|---|
| 422 | «Seleccione una imagen.» / «El archivo está vacío.» | No se envió archivo o está vacío |
| 422 | «Formato no válido. Use JPG, PNG o WebP.» | El archivo real no es una imagen (la extensión o el `Content-Type` del navegador mienten) |
| 422 | «La imagen supera el tamaño máximo de 10 MB.» | Supera `IMAGE_MAX_UPLOAD_MB` |
| 500 | «El servidor no tiene soporte WebP (extensión GD requerida).» | Falta la extensión `gd` en el servidor |
| 500 | «Error interno del servidor» | Fallo inesperado; el motivo real queda en `backend/storage/app.log` |

Los mensajes se muestran con `getApiErrorMessage()` (`src/lib/api.ts`) en los
toasts de éxito/error; los errores 422 con detalle por campo se leen con
`getApiFields()`.

### Si las subidas fallan con 500 en el servidor (cPanel)

1. **Habilitar la extensión `fileinfo`**: cPanel → *Select PHP Version* → PHP 8.1 →
   pestaña **Extensions** → marcar `fileinfo` (y de paso `gd` y `exif`) → guardar.
   Sin `fileinfo` el backend no puede detectar el MIME real del archivo.
2. Comprobar permisos de escritura de `backend/public/uploads/` (755/775).
3. Leer la última traza de `backend/storage/app.log` para ver el error exacto.

> El backend tiene un respaldo: si `fileinfo` no está disponible, la detección de
> MIME cae a `getimagesize()` y deja un aviso en el log, pero lo correcto es
> tener `fileinfo` habilitada.

## Ficha de asociado · impresión

Módulo `src/features/fichas/` (no guarda nada en la BD local; los datos vienen
del directorio externo).

### Generación

1. Seleccionar la razón social (auto-rellena el RUC, que es editable) e ingresar
   el representante legal.
2. Al generar, la vista muestra la ficha en pantalla con el botón **Imprimir**.

### Campos

- **Solo lectura:** `RUC`, `Razón social` y `Representante legal`.
- **Editables en el preview:** dirección, teléfonos, página web, **categoría**,
  fecha de ingreso, descripción de la actividad (sector), comités, subcomités y
  observaciones. Los cambios son locales al preview (no se envían a la API).

**Categoría** es un dato manual: la vista `vista_directorio` de Supabase no
tiene esa columna. El select usa las opciones del ejemplo legacy:

`1RA A`, `1RA B`, `1RA C`, `2DA`, `3RA`, `4TA`, `5TA`, `5TA A`, `6TA`
(valor inicial: `1RA A`).

### Impresión (A4)

- La distribución replica `docs/impresion.php` y las filas empiezan a la misma
  distancia del borde superior que en el ejemplo (margen de página
  `7mm 7mm 7mm 20mm` + 120px de separación).
- La ficha ocupa todo el alto de la página; el contenido no se superpone.
- Pie de página fijo (pantalla e impresión):
  `Copyright © 2019 - {año actual} Cámara de Comercio e Industria de Arequipa (https://www.camaraarequipa.org.pe). Todos los derechos reservados.`
  El año se calcula con `new Date().getFullYear()`.
- No imprimimos fecha, título ni paginación. **El título del documento se vacía
  automáticamente** durante `window.print()` (se restaura al terminar).
- **Fecha, paginación y URL son encabezados/pies del navegador** y no se pueden
  quitar con CSS: en el diálogo de impresión de Chrome/Edge hay que **desmarcar
  «Encabezados y pies de página»** (una sola vez, el navegador lo recuerda).

### CSS de impresión

Todo vive en `src/index.css`: el bloque `@media print` (cabecera de la app
oculta, `.ficha-print` a altura de página y `.ficha-pie`) y `@page`.
