# Gestión de Empleados

Aplicación web para la administración de empleados (alta, consulta, edición, filtrado, paginación y borrado lógico), construida con **Laravel**, **Inertia.js**, **Vue 3**, **TypeScript** y **Tailwind CSS v4**.

---

## Capturas de pantalla

### Dashboard
![Dashboard](docs/images/dashboard.png)

### CRUD de Empleados
![CRUD de Empleados](docs/images/empleados-crud.png)

---

## Stack tecnológico

- **Backend:** PHP `^8.6`, Laravel `^13.17`, Laravel Fortify, Laravel Wayfinder, Inertia Laravel `^3.0`
- **Base de datos:** PostgreSQL (`pgsql`)
- **Almacenamiento de imágenes:** Cloudinary (`cloudinary/cloudinary_php`)
- **Frontend:** Vue 3 (`^3.5`), TypeScript, Inertia Vue 3 (`^3.0`), Tailwind CSS v4, Reka UI, Lucide Icons (`@lucide/vue`)
- **Herramientas de desarrollo:** Vite (`vite-plus`), `vue-tsc`, Laravel Pint, Larastan / PHPStan, PHPUnit

---

## Requisitos previos

Asegúrate de tener instalado en tu máquina local:

- **PHP >= 8.3** (con extensiones `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `fileinfo`, `gd`)
- **Composer**
- **Node.js >= 20** y **npm**
- **PostgreSQL** (en ejecución)
- Cuenta o URL de **Cloudinary** (opcional si no se subirán fotos, o configurada en `CLOUDINARY_URL`)

---

## Instalación y ejecución en local

1. **Clonar el repositorio**
   ```bash
   git clone <URL_DEL_REPOSITORIO>
   cd employes-app
   ```

2. **Instalar dependencias de PHP y Node.js**
   ```bash
   composer install
   npm install
   ```

3. **Configurar variables de entorno**
   Copia el archivo de ejemplo y edita tus credenciales locales:
   ```bash
   cp .env.example .env
   ```
   En Windows PowerShell:
   ```powershell
   Copy-Item .env.example .env
   ```
   Ajusta en `.env` la conexión a PostgreSQL y Cloudinary:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=employesDB
   DB_USERNAME=postgres
   DB_PASSWORD=tu_password

   CLOUDINARY_URL=cloudinary://API_KEY:API_SECRET@CLOUD_NAME
   ```

4. **Generar la clave de la aplicación**
   ```bash
   php artisan key:generate
   ```

5. **Crear la base de datos y ejecutar migraciones + seeders**
   Asegúrate de haber creado la base de datos (`employesDB` o la que hayas definido en `.env`) en PostgreSQL, y luego ejecuta:
   ```bash
   php artisan migrate --seed
   ```
   Esto creará las tablas y poblará los catálogos iniciales (`CargoSeeder` y `NivelSeeder`).

6. **Levantar el entorno de desarrollo**
   Puedes iniciar servidor y Vite juntos con:
   ```bash
   composer run dev
   ```
   O en dos terminales por separado:
   ```bash
   php artisan serve
   npm run dev
   ```

   Finalmente abre `http://localhost:8000` en tu navegador.

---

## Comandos útiles

- **Compilar assets para producción:**
  ```bash
  npm run build
  ```
- **Verificar tipos de TypeScript / Vue:**
  ```bash
  npm run types:check
  ```

---

## Arquitectura y acomodo del proyecto

El proyecto sigue una separación por responsabilidades tanto en backend como en frontend:

### Backend (`app/`)
- **`Http/Controllers/`**: Orquestan las peticiones HTTP y devuelven respuestas Inertia (`DashboardController`, `EmpleadoController`).
- **`Http/Requests/Empleado/`**: Form Requests (`StoreEmpleadoRequest`, `UpdateEmpleadoRequest`) encargados de la validación de entrada.
- **`Actions/Empleado/`**: Clases de acción enfocadas en una sola operación de negocio (`UpsertEmpleadoAction`, `DeleteEmpleadoAction`).
- **`Models/`**: Modelos Eloquent (`Empleado` con `SoftDeletes`, `Cargo`, `Nivel`, `User`).
- **`Services/`**: Integraciones externas, como `CloudinaryStorageService` para la carga y reemplazo de fotografías.

### Frontend (`resources/js/`)
- **`pages/`**: Vistas principales renderizadas por Inertia:
  - `Dashboard.vue`: Métricas de empleados activos/bajas y tabla con los últimos 5 ingresos activos.
  - `Empleados/Index.vue`: Orquestador del módulo CRUD de empleados.
- **`components/Empleados/`**: Componentes de presentación y modales del módulo:
  - `EmpleadosFilters.vue`, `EmpleadosTable.vue`, `EmpleadosPagination.vue`
  - `EmpleadoFormModal.vue`, `DeleteEmpleadoModal.vue`, `FotoPreviewModal.vue`
- **`components/ui/`**: Componentes base reutilizables (botones, inputs, sidebar, tooltips, etc.) estilizados con Tailwind CSS v4.
- **`composables/`**: Lógica reactiva desacoplada de la vista (`useEmpleadoFilters.ts`, `useEmpleadoForm.ts`, `useAppearance.ts`).
- **`lib/`**: Utilidades puras compartidas (`formatters.ts` para moneda, fechas e iniciales; `utils.ts`).
- **`types/`**: Definiciones e interfaces TypeScript (`empleados.ts`, `auth.ts`, `navigation.ts`).
- **`routes/`**: Rutas tipadas generadas con Laravel Wayfinder.
