# DJLEventos

DJLEventos es una plataforma modular desarrollada en PHP 8.2 que permite gestionar el ciclo completo de registro y acreditación de congresos, conferencias y eventos similares. El objetivo es contar con una solución **auto‑contenida** que funcione tanto en entornos de desarrollo como en operación en campo (kioscos) sin dependencias de frameworks pesados. Incluye soporte para administración de usuarios y roles, importación y exportación masiva de asistentes, emisión de gafetes y certificados, control de accesos y alimentos, así como una API pública basada en JWT para integraciones externas.

## Características principales

* **Multievento**: cree, edite y clone eventos con configuraciones independientes (branding, campos de registro, horarios, aforos, categorías de tickets, etc.).
* **RBAC**: defina roles y permisos granulares (`admin`, `coordinador`, `acreditador`, `invitado`) para limitar las acciones que cada usuario puede realizar.
* **Registro de participantes**: formulario público configurable, importación desde CSV/Excel y edición masiva desde el panel de administración.
* **Acreditación y check‑in**: kiosco en modo pantalla completa con lector QR embebido (biblioteca ZXing), impresión de gafetes al momento, reglas de reingreso y bitácora de accesos.
* **Control de comidas**: gestión de cupos por franja, verificación mediante QR y reportes de consumos.
* **Salones y sesiones**: catálogo de salas con aforo, registro previo a sesiones y control de acceso en puerta.
* **Diseñador de gafetes y certificados**: suba plantillas o arrastre campos sobre diseños existentes y genere PDFs utilizando Dompdf o comandos ZPL para impresoras térmicas.
* **Dashboard y reportes**: visualización de métricas clave a través de tablas y gráficos (Chart.js). Exportación a CSV, XLSX o PDF.
* **API pública**: endpoints autenticados vía JWT para operaciones de lectura y escritura. Ideal para aplicaciones móviles o integraciones con sistemas de terceros.

## Estructura del proyecto

```
DJLEventos/
├── app/                # Código fuente principal
│   ├── config/         # Configuraciones de entorno y base de datos
│   ├── core/           # Clases base (Router, Controller, Model, Auth, RBAC, CSRF, Helpers)
│   ├── controllers/    # Controladores por módulo
│   ├── models/         # Modelos de datos (ORM ligero utilizando PDO)
│   ├── views/          # Vistas (plantillas AdminLTE) separadas por módulo
│   └── services/       # Servicios auxiliares (PDF, QR, Mailer)
├── public/             # Directorio público accesible por el servidor web
│   ├── index.php       # Punto de entrada (front controller)
│   └── assets/         # Archivos estáticos (CSS/JS/Imágenes)
├── storage/            # Espacio para plantillas, PDFs generados y logs
├── vendor/             # Dependencias gestionadas por Composer (no se incluye en este repositorio)
├── composer.json       # Definición de dependencias y autoload
├── .env.example        # Ejemplo de variables de entorno
├── database.sql        # Script inicial para crear las tablas principales
└── README.md           # Este documento
```

## Requisitos

* PHP 8.2 o superior con extensiones `pdo_mysql` y `openssl` habilitadas.
* MySQL 8.0 (o MariaDB equivalente) con permisos para crear bases de datos y tablas.
* Composer para gestión de dependencias.
* Servidor web (Apache, Nginx, built‑in de PHP) configurado para apuntar al directorio `public/` como raíz del proyecto.

## Instalación

1. **Clonar el repositorio**

   ```bash
   git clone https://example.com/djleventos.git
   cd djleventos
   ```

2. **Instalar dependencias**

   Asegúrese de tener [Composer](https://getcomposer.org/) instalado. Ejecute:

   ```bash
   composer install
   ```

3. **Configurar variables de entorno**

   Copie el archivo `.env.example` a `.env` y edite los valores según su entorno.

   ```bash
   cp .env.example .env
   nano .env
   ```

   Configure `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `BASE_URL` y los parámetros SMTP para el envío de correos.

4. **Crear la base de datos**

   Cree una base de datos vacía llamada `djleventos` o el nombre que haya indicado en su `.env`. Luego ejecute el script `database.sql` para crear las tablas básicas:

   ```bash
   mysql -u <usuario> -p < db.sql
   ```

5. **Inicializar el servidor**

   Puede utilizar el servidor embebido de PHP para pruebas locales:

   ```bash
   php -S localhost:8000 -t public
   ```

   Acceda en su navegador a `http://localhost:8000/`. Si todo está correctamente configurado, verá la pantalla de login.

## Uso básico

1. **Crear el usuario administrador**: inserte un usuario con rol `admin` en la tabla `users` (vea `database.sql` para más detalles). Para generar contraseñas seguras utilice `password_hash()` de PHP.
2. **Acceder al panel**: inicie sesión con el usuario administrador para acceder al dashboard. Desde allí puede crear eventos, importar asistentes y gestionar las distintas funcionalidades.
3. **Configurar eventos**: defina los campos requeridos para el registro, suba plantillas de gafetes/certificados y establezca políticas de acceso.

## Estructura MVC

La arquitectura se basa en un MVC ligero propio:

* **Router** lee la URL y determina el controlador y método a ejecutar.
* **Controller** orquesta la lógica de negocio y decide qué vistas renderizar.
* **Model** encapsula el acceso a la base de datos mediante PDO.
* **Views** son plantillas PHP que utilizan la estructura de AdminLTE para la interfaz.

## Extensión y módulos futuros

Este repositorio incluye un esqueleto funcional de las funcionalidades más críticas (login, RBAC, CRUD básico de eventos y asistentes, kiosco de acreditación simple). Los módulos de comidas, sesiones, diseñador de gafetes/certificados, reportes avanzados y API pública están esbozados a nivel de estructura para facilitar su desarrollo posterior. Se recomienda seguir las convenciones existentes al añadir nueva funcionalidad.

## Licencia

Este proyecto se proporciona como base de aprendizaje y puede ser adaptado a las necesidades de su organización. No se otorga ninguna garantía de funcionamiento en producción sin pruebas exhaustivas.