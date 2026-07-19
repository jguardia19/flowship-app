# FlowShip

Plataforma web para gestionar el flujo logístico de principio a fin: pedidos, entregas, paqueterías, seguimiento y clientes.

## Características

- **Autenticación** con JWT y sesión persistente (Pinia)
- **Dashboard** con acceso según rol de usuario
- **Entregas** — gestión general de entregas
- **Paquetería** — vista y registro de envíos
- **Medidas de paquetería** — captura de dimensiones
- **Entregas de vendedor** — entregas asignadas por usuario
- **Clientes** — administración de clientes
- **Códigos postales extendidos** — zonas de cobertura
- **Configuración** — ajustes del sistema (administradores)
- **PWA** — instalable como app con service worker

## Stack tecnológico

| Capa        | Tecnología                          |
| ----------- | ----------------------------------- |
| Frontend    | Vue 3, Quasar Framework 2, Vite     |
| Estado      | Pinia + pinia-plugin-persistedstate |
| HTTP        | Axios                               |
| Backend API | PHP (carpeta `api/`)                |
| Estilos     | SCSS                                |

## Requisitos

- Node.js 18, 20, 22, 24, 26 o 28
- npm >= 6.13.4

## Instalación

```bash
# Clonar el repositorio
git clone <url-del-repositorio>
cd flowShip

# Instalar dependencias
npm install
```

## Desarrollo

```bash
npm run dev
```

La app se abre en `http://localhost:9000/entregas/` (puerto configurable por Quasar).

## Build de producción

```bash
npm run build
```

Los archivos generados quedan en `dist/spa/`. El `publicPath` configurado es `/entregas/`.

## Lint

```bash
npm run lint
```

## Configuración de la API

La URL base del backend se define en `quasar.config.js`:

```js
build: {
  env: {
    API_URL: 'https://programacion.importadorasupernova.com/api/entregas/',
    DEBUG: false,
  },
}
```

Para desarrollo local, descomenta y ajusta la URL alternativa en el mismo archivo:

```js
// API_URL: 'http://localhost/supernova-almacen-api/entregas/',
```

Axios inyecta automáticamente el token JWT desde `localStorage` en cada petición (`src/boot/axios.js`).

## Roles de usuario

| Rol            | Acceso principal                                      |
| -------------- | ----------------------------------------------------- |
| Administrador  | Todas las secciones                                   |
| Supervisor     | Entregas, paquetería y medidas                        |
| Paquetería     | Paquetería, medidas y códigos postales                |
| Vendedor       | Mis entregas, clientes y códigos postales             |
| Operador       | Entregas                                              |

## Estructura del proyecto

```
flowShip/
├── api/                    # API REST en PHP
├── public/                 # Assets estáticos e iconos PWA
├── src/
│   ├── assets/             # Logos, imágenes e iconografía FlowShip
│   ├── boot/               # Axios, notificaciones
│   ├── components/         # Componentes reutilizables
│   ├── css/                # Estilos globales y variables Quasar
│   ├── layouts/            # LoginLayout, MainLayout
│   ├── pages/              # Vistas de la aplicación
│   ├── router/             # Rutas y guards de autenticación
│   └── stores/             # Stores Pinia
├── src-pwa/                # Service worker y manifest PWA
└── quasar.config.js        # Configuración Quasar / Vite
```

## Rutas principales

| Ruta                              | Descripción                    |
| --------------------------------- | ------------------------------ |
| `/`                               | Login                          |
| `/admin`                          | Dashboard                      |
| `/admin/entregas`                 | Gestión de entregas            |
| `/admin/entregas-paqueteria`      | Vista de paquetería            |
| `/admin/medidas-paqueteria`       | Registro de medidas            |
| `/admin/entregas-vendedor`        | Entregas del vendedor          |
| `/admin/clientes`                 | Clientes                       |
| `/admin/codigos-postales-extendidos` | Códigos postales extendidos |
| `/admin/configuracion`            | Configuración                  |

## Despliegue

Existe un workflow de GitHub Actions en `.github/worflows/deploy.yml` (en configuración).

Para desplegar manualmente, sube el contenido de `dist/spa/` al servidor web configurado con base path `/entregas/`.

## Autor

Jose Guardia — [jguardia19@gmail.com](mailto:jguardia19@gmail.com)
