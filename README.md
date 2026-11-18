# Sistema de Gestión de Personajes Star Wars

Aplicación web para gestionar personajes de Star Wars con CRUD completo e importación desde la API pública [SWAPI](https://swapi.py4e.com/documentation).

## Información del Candidato

Nombre: Gabriel Fernando Ali Cuchallo
Email: gabrielfernandoali@gmail.com
Teléfono: +591 75362958

## Requisitos del Sistema

- PHP 8.3+ con las extensiones `pdo_mysql`, `mbstring`, `xml` y `curl`
- Composer 2
- Node.js 22+ (probado con Node.js 24)
- MySQL 8+ (instalado localmente o en Docker)

## Instalación

### 1. Clonar repositorio

```bash
git clone https://github.com/AliCuchalloGabrielFerando/laravel-swapi-crud.git
cd laravel-swapi-crud
```

### 2. Instalar dependencias

```bash
composer install
npm install
```

### 3. Configurar base de datos

```bash
cp .env.example .env
php artisan key:generate
```

Editar en `.env` las credenciales de MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=personajes_swapi
DB_USERNAME=laravel
DB_PASSWORD=tu_clave
```

**Opción con Docker** (si no tienes MySQL instalado):

```bash
docker run -d --name mysql-swapi -p 127.0.0.1:3306:3306 \
  -e MYSQL_DATABASE=personajes_swapi \
  -e MYSQL_USER=laravel \
  -e MYSQL_PASSWORD=tu_clave \
  -e MYSQL_ROOT_PASSWORD=root \
  mysql:8
```

> Usar `DB_HOST=127.0.0.1` (no `localhost`) para que PHP se conecte por TCP al contenedor.

### 4. Ejecutar migraciones

```bash
php artisan migrate
```

### 5. Compilar assets

```bash
npm run build
```

### 6. Iniciar servidor

```bash
php artisan serve
```

Para desarrollo, `composer run dev` levanta Laravel y Vite juntos con recarga automática.

### 7. Acceder

http://localhost:8000/personajes

## Funcionalidades Implementadas

Obligatorias:

- CRUD completo de personajes
- Integración con SWAPI (importación por ID con manejo de errores)
- Validaciones backend y frontend
- Paginación (10 por página)
- Componentes Vue reutilizables
- Diseño responsive
- Loading states y mensajes de éxito/error

Bonus:

- Service Layer (`SwapiService`)
- TypeScript en el frontend
- Suite de tests con Pest: CRUD, validaciones, importación desde SWAPI simulada con `Http::fake()` y mapeo del enum
- GitHub Actions: en cada push se ejecutan los tests, el linter, el formato y el chequeo de tipos

Adicional:

- Enum de PHP (`App\Enums\Genero`) como única fuente de los géneros válidos
- Excepción propia (`SwapiException`) para los errores de la API

## Tecnologías

- Laravel 13
- PHP 8.3+
- Vue.js 3 (Composition API, `<script setup>`) con TypeScript
- Inertia.js 3
- Tailwind CSS 4
- Vite
- MySQL 8

## Notas

- **Versión de Laravel:** la prueba indica "Laravel 10+". Se confirmó con la empresa que era válido usar la última versión (Laravel 13), que requiere PHP 8.3+.
- **Creación del proyecto:** con `laravel new`, sin starter kit. Se eligió Vue como stack frontend, lo que preconfigura Inertia, Vue, Tailwind y TypeScript, sin autenticación ni código de ejemplo.
- **Datos de SWAPI.** Algunos valores de la API requieren limpieza:
    - `"unknown"`, `"n/a"` y `"none"` en altura, masa y colores se guardan como `null`.
    - Masas con separador de miles (Jabba, ID 16: `"1,358"`) se limpian antes de convertir a entero.
    - Si altura o masa superan los límites de validación (300 cm / 500 kg), se guardan como `null`, para que el registro siga siendo editable con las mismas reglas del formulario.
    - Géneros fuera del mapeo (`hermaphrodite`, `none`) se guardan como `n/a`.
    - El planeta de origen se obtiene con una segunda petición a la URL de `homeworld`. Si falla, el personaje se importa sin planeta.
    - El ID 17 no existe en SWAPI (responde 404) y se informa al usuario.

## Decisiones Técnicas

### 1. Organización del código backend

Dejé el controller simple y separé el resto en piezas pequeñas:

- Las validaciones del formulario están en un Form Request (`PersonajeRequest`), que uso al crear y al editar.
- Toda la conexión con SWAPI está en un servicio (`SwapiService`): pide los datos, los traduce al español y los limpia. El controller solo lo llama y guarda el resultado.
- Los géneros válidos están en un Enum (`Genero`), para tenerlos definidos en un solo lugar.

Así, si cambia la API o las reglas, sé exactamente qué archivo tocar.

### 2. Componentes Vue

- **`PersonajeForm`**: el formulario con todos los campos. Lo uso en Crear y en Editar; cada página solo le dice con qué datos empieza y a dónde se envía.
- **`Pagination`**: los botones de página. Sirve para cualquier listado paginado de Laravel, no solo el de personajes.
- **`ImportModal`**: la ventana para importar desde SWAPI, con su propio formulario y su indicador de carga.
- **`AppLayout`**: el diseño común de todas las páginas, con los mensajes de éxito y error.

Son reutilizables porque no dependen de una página concreta: reciben lo que necesitan desde fuera.

### 3. Manejo de errores de SWAPI

- **API caída o lenta:** la petición espera como máximo 10 segundos. Si no responde, el usuario ve "No se pudo conectar con SWAPI".
- **ID que no existe** (por ejemplo, el 17): se muestra "No existe un personaje con ese ID".
- **ID repetido o fuera de rango:** se valida antes de llamar a la API, así no se hace una petición innecesaria. Además, la base de datos no permite dos registros con el mismo `swapi_id`.
- **Datos raros de la API** ("unknown", masas como "1,358", géneros fuera de la lista): se limpian antes de guardar (ver Notas).
- **Si falla solo el planeta**, el personaje se importa igual, sin planeta.

Todos los errores se muestran dentro del modal, y están cubiertos por tests que simulan la API.

### 4. Validaciones

- **En el backend** (Form Request), que es la validación de verdad: nadie puede saltársela.
- **En el frontend**, con atributos HTML (`required`, `min`, `max`), para avisar al usuario antes de enviar el formulario.
- **En la base de datos**, con un índice único en `swapi_id` para que nunca se duplique un personaje importado.

Elegí validar en el backend porque la validación del navegador se puede saltar; la del frontend es solo para que el usuario tenga una mejor experiencia.

### 5. Mayor dificultad

Aprender la sintaxis de Vue y pude adaptarme entendiendo sus diferencias con blade y su estructura.

### 6. Uso de Inteligencia Artificial

Sí, usé Claude (Claude Code) durante el desarrollo, como guía:

- **Planificación:** me ayudó a dividir la prueba en fases y a identificar de antemano los casos difíciles de SWAPI.
- **Backend:** escribí el código a partir de explicaciones y pseudocódigo, y Claude revisaba los archivos y señalaba errores (reglas de validación incompletas, rutas mal definidas).
- **Frontend:** no conocía Vue (vengo de Blade), así que Claude me mostró el código de los componentes y páginas con explicaciones de la sintaxis. Lo escribí en el proyecto después de entender cada parte, comparándolo con su equivalente en Blade.
- **Tests y README:** me guió en la estructura de los tests con Pest y redactó un borrador de este README, que revisé y ajusté.

Para validar el código usé los tests con Pest, Laravel Pint, el linter y el chequeo de tipos del frontend, y probé manualmente en el navegador con IDs reales de SWAPI (1, 16 y 17).

### 7. Mejoras futuras

- Búsqueda por nombre y filtro por género en el listado.
- Comando Artisan para importar varios personajes a la vez, reutilizando `SwapiService`.
- Seeders con datos de prueba usando la factory.

### 8. Autoevaluación

Un 8. Lo mejor fue implementar el servicio que pide los datos y los mapea.

### 9. Tiempo invertido

4 horas.
