# 🤖 Agentic RAG Lab (PHP Filament & Laravel 13)

**Agentic RAG Lab** es una plataforma interactiva de alto rendimiento construida integramente sobre **Laravel 13** y **Filament v3/v4**. Está diseñada para la creación, gestión, simulación y orquestación de agentes de Inteligencia Artificial potenciados con **RAG (Retrieval-Augmented Generation)**. La arquitectura se presenta como un monolito acoplado donde tanto el portal público/frontend interactivo como la consola administrativa avanzada residen en la misma aplicación Laravel impulsada por Livewire, Filament Panels y Tailwind CSS.

---

## 📐 Arquitectura del Sistema

La solución utiliza una arquitectura monolítica acoplada modular en **Laravel 13**, compartiendo modelos Eloquent, servicios PHP de orquestación, cola de trabajo (Redis/Database) y la base de datos relacional/vectorial.

```mermaid
graph TD
    User([Usuario Final / Evaluador]) -->|Interactúa| PublicPanel[Frontend Acoplado - Laravel + Livewire + Filament]
    Admin([Administrador / Developer]) -->|Gestiona| AdminPanel[Backend Admin - Filament Panel /admin]
    
    PublicPanel -->|Simulaciones & Chat RAG| RAGService[Servicio Orquestador RAG & Agentes en PHP]
    AdminPanel -->|CRUD de Agentes & Conocimiento| DB[(Database MySQL/PostgreSQL + Vector Store)]
    
    RAGService -->|Vectorización & Consultas| DB
    RAGService -->|Inferencia LLM & Embeddings| LLM[Modelos LLM - Gemini, OpenAI, Claude, Ollama]
```

### ⚛️ Frontend Acoplado (`/` & `/lab`)
* **Core**: Laravel 13, Livewire 3/4, Alpine.js y Filament Components.
* **Estilos**: Tailwind CSS con tema personalizado **Dark Glassmorphism**, efectos de neón, tarjetas con bordes reactivos y micro-animaciones fluidas.
* **Componentes e Interfaces**:
  * **Simulador RAG Interactivo**: Componente Livewire dinámico que guía visualmente al usuario a través de los 5 pasos fundamentales del flujo RAG (Ingesta de documentos, Chunking, Generación de Embeddings, Búsqueda Vectorial por Similitud de Coseno y Aumento de Prompt con Inferencia).
  * **Showcase Multi-Agente en Vivo**: Visualizador interactivo de pipelines donde un Agente Orquestador delega tareas a Agentes Especialistas (Buscador, Analista, Redactor) con traza temporal y ejecución en tiempo real.
  * **Playground de Chat RAG**: Interfaz estilo conversacional con inspección de contexto recuperado, métricas de latencia, consumo de tokens y depuración de chunks utilizados.

### 🎛️ Backend de Administración (`/admin`)
* **Core**: Filament Admin Panel v3/v4.
* **Funcionalidades**:
  * **AI Agent Builder (Recursos Filament)**: Creación y configuración parametrizada de agentes inteligentes (definición de Prompts de Sistema, selección de modelo LLM, temperatura, Top-P, asignación de bases de conocimiento y activación de herramientas/functions).
  * **Gestión de Base de Conocimiento RAG**: Carga y procesamiento asíncrono de documentos (PDF, TXT, DOCX, Markdown), visualización de fragmentos (chunks), cálculo estimado de tokens e indexación vectorial.
  * **Dashboard & Analítica (Widgets Filament)**: Indicadores clave (KPIs), gráficos de consumo de tokens en tiempo real, latencias promedio, distribución de consultas por modelo y visor de logs de ejecución multi-agente.
  * **Gestión de Usuarios y Seguridad**: Integración con Filament Shield (Roles y Permisos RBAC: Admin, Developer, Viewer).

### 💾 Persistencia y Almacenamiento
* **Base de Datos Relacional y Vectorial**: PostgreSQL (con extensión `pgvector`) o MySQL 8.x con almacén vectorial indexado para guardar embeddings y registros del sistema.
* **Sistema de Colas y Cache**: Redis / Laravel Queue para la extracción asíncrona de texto, fragmentación y generación de vectores sin bloquear la interfaz.

---

## 💻 Requisitos del Sistema e Instalación Local

### Requisitos Previos
* **PHP**: 8.3 o superior (con extensiones `pdo`, `mbstring`, `openssl`, `curl`, `xml`, `zip`)
* **Composer**: 2.7 o superior
* **Node.js**: 20+ y **npm**
* **Base de Datos**: PostgreSQL 16+ con `pgvector` o MySQL 8.0+
* **Redis**: Opción recomendada para colas y caché

### Pasos de Instalación

1. **Clonar el repositorio e instalar dependencias de PHP**:
   ```bash
   composer install
   ```

2. **Instalar dependencias de Frontend (NPM)**:
   ```bash
   npm install
   ```

3. **Configurar el archivo de entorno**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Configura tus credenciales de Base de Datos y las llaves de API para proveedores LLM (`GEMINI_API_KEY`, `OPENAI_API_KEY`, etc.).*

4. **Ejecutar Migraciones y Seeders (Crear tablas y usuario administrador de prueba)**:
   ```bash
   php artisan migrate --seed
   ```

5. **Compilar recursos o iniciar servidor de desarrollo de Vite**:
   ```bash
   npm run dev
   ```

6. **Iniciar el servidor de Laravel y los workers de cola**:
   ```bash
   php artisan serve
   ```
   *En otra terminal, ejecuta el worker para procesar la vectorización de documentos:*
   ```bash
   php artisan queue:work
   ```

7. **Acceso a la plataforma**:
   * **Frontend Acoplado / Simulador RAG**: `http://localhost:8000/`
   * **Panel Administrativo Filament**: `http://localhost:8000/admin`

---

## 🌐 Despliegue en Producción (Plesk + Nginx + PHP-FPM + Laravel 13)

Al ser una plataforma monolítica acoplada en Laravel 13 y Filament, el despliegue en servidor Plesk (Ubuntu) es directo y uniforme bajo una sola instalación.

### 1. Configuración del Dominio / Subdominio en Plesk
1. Crea el dominio o subdominio principal en tu panel Plesk (ej. `rag.tudominio.com`).
2. Habilita el certificado SSL con **Let's Encrypt**.
3. Apunta la raíz del sitio web (**Document Root**) a la carpeta `public` de la aplicación Laravel:
   `/var/www/vhosts/tudominio.com/rag.tudominio.com/public`

### 2. Despliegue del Código y Configuración de Producción
1. Clona el proyecto en la carpeta de la suscripción Plesk via SSH.
2. Instala dependencias en modo producción:
   ```bash
   composer install --optimize-autoloader --no-dev
   npm install && npm run build
   ```
3. Configura el archivo `.env` en el servidor con los valores de producción (`APP_ENV=production`, `APP_DEBUG=false`, credenciales de BD y servicios LLM).
4. Ejecuta migraciones y optimización de caché de Laravel:
   ```bash
   php artisan migrate --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan event:cache
   ```

### 3. Configuración del Daemon de Colas (Systemd Service)
Para garantizar el procesamiento continuo de ingestión de documentos y vectorización RAG en segundo plano:

1. Crea el servicio systemd en el servidor SSH:
   ```bash
   sudo nano /etc/systemd/system/laravel-queue-rag.service
   ```
2. Inyecta la siguiente configuración:
   ```ini
   [Unit]
   Description=Laravel Queue Worker - Agentic RAG Lab
   After=network.target

   [Service]
   User=franc
   WorkingDirectory=/var/www/vhosts/tudominio.com/rag.tudominio.com
   ExecStart=/usr/bin/php artisan queue:work --sleep=3 --tries=3 --max-time=3600
   Restart=always
   RestartSec=5

   [Install]
   WantedBy=multi-user.target
   ```
3. Activa y arranca el servicio:
   ```bash
   sudo systemctl daemon-reload
   sudo systemctl enable laravel-queue-rag
   sudo systemctl start laravel-queue-rag
   ```

---

## 🛠️ Tecnologías Utilizadas

* **Framework PHP**: [Laravel 13](https://laravel.com)
* **Admin & UI Engine**: [Filament v3/v4](https://filamentphp.com)
* **Frontend Reactivo**: [Livewire 3/4](https://livewire.laravel.com) & [Alpine.js](https://alpinejs.dev)
* **Estilos**: [Tailwind CSS](https://tailwindcss.com)
* **Motor de Base de Datos**: PostgreSQL + `pgvector` / MySQL 8
* **Orquestación LLM**: Servicios de Inferencia PHP integrados con Google Gemini API, OpenAI API y Ollama.
