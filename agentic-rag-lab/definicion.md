# 📋 Documento de Definición de Requerimientos y Construcción para Agentes Antigravity
## Proyecto: Agentic RAG Lab (PHP Filament & Laravel 13)

---

## 1. 🎯 Objetivo del Proyecto y Visión General

El propósito de este documento es definir de manera exhaustiva las especificaciones técnicas, funcionales y de arquitectura para la construcción autónoma por parte de los **agentes de Antigravity** de la plataforma **Agentic RAG Lab**.

**Agentic RAG Lab** es un sistema monolítico acoplado desarrollado sobre **Laravel 13** y **Filament v3/v4**. La plataforma combina:
1. Un **Frontend Acoplado e Interactivo** (construido con Laravel, Livewire y Componentes Filament/Tailwind) para visualizar, simular y probar flujos de Retrieval-Augmented Generation (RAG) y orquestación multi-agente en tiempo real.
2. Un **Backend de Administración y Consola de Agentes** (construido con Filament Admin Panel) para administrar el ciclo de vida de los agentes de IA, bases de conocimiento vectorial, ingesta de archivos, métricas de consumo de tokens y políticas de acceso.

---

## 2. 🛠️ Stack Tecnológico y Requisitos del Entorno

| Componente | Tecnología / Librería | Versión Requerida | Propósito |
| :--- | :--- | :--- | :--- |
| **Lenguaje Backend** | PHP | 8.3+ / 8.4 | Motor de ejecución principal |
| **Framework Web** | Laravel | 13.x | Arquitectura base, ORM Eloquent, Colas, Eventos, HTTP Client |
| **Admin Panel & UI** | Filament | v3.x / v4.x | Panel de administración, formulación de recursos y widgets |
| **Frontend Reactivo** | Livewire | 3.x / 4.x | Componentes reactivos en tiempo real para el frontend acoplado |
| **Interactividad Client-side**| Alpine.js | 3.x | Micro-interacciones y manipulación DOM liviana |
| **Estilos & Diseño** | Tailwind CSS v3/v4 | Custom Config | Tema Dark Glassmorphism, bordes neón, utilidades avanzadas |
| **Base de Datos** | PostgreSQL / MySQL | PG 16+ con `pgvector` o MySQL 8.0+ | Almacenamiento relacional y vectorial de embeddings |
| **Colas y Caché** | Redis | 7.x | Procesamiento asíncrono de ingesta RAG y caché de vectores |
| **Inferencia de LLM** | Google Gemini API / OpenAI / Anthropic / Ollama | HTTP Client / Laravel AI / Prism package | Generación de texto y cálculo de embeddings |

---

## 3. 🏗️ Arquitectura de Software y Estructura de Directorios

La aplicación se estructura siguiendo el patrón monolítico modular acoplado propio de Laravel + Filament:

```text
agentic-rag-lab/
├── app/
│   ├── Console/
│   │   └── Commands/              # Comandos Artisan para re-indexación vectorial y pruebas LLM
│   ├── Filament/
│   │   ├── Pages/                 # Páginas customizadas del panel administrativo (ej. RAG Playroom)
│   │   ├── Resources/             # AgentResource, KnowledgeBaseResource, DocumentResource, UserResource
│   │   └── Widgets/               # TokenUsageChartWidget, LatencyStatsWidget, AgentLogViewerWidget
│   ├── Jobs/                      # ProcessDocumentChunkingJob, GenerateVectorEmbeddingsJob
│   ├── Livewire/                  # Componentes reactivos del Frontend Acoplado
│   │   ├── RagSimulator.php       # Simulador interactivo de 5 pasos RAG
│   │   ├── MultiAgentFlow.php     # Visualizador en tiempo real de flujo multi-agente
│   │   └── ChatPlayground.php     # Interfaz de chat conversacional con inspección de contexto
│   ├── Models/                    # Eloquent Models (User, Agent, KnowledgeBase, Document, Chunk, Session, Message, Log)
│   ├── Providers/                 # FilamentPanelProvider, RAGServiceProvider
│   └── Services/                  # Capa del Dominio RAG & Agentes
│       ├── Agents/                # MultiAgentOrchestrator, SearchAgent, WriterAgent
│       ├── Embeddings/            # EmbeddingGeneratorService (Gemini / OpenAI)
│       ├── RAG/                   # ChunkingService, ContextRetrieverService, RAGPipelineService
│       └── VectorStore/           # VectorStoreInterface, PgVectorStore, CustomDbVectorStore
├── config/                        # Configuraciones de Laravel, Filament, RAG y Servicios LLM
├── database/
│   ├── factories/                 # Factories para pruebas unitarias e integración
│   ├── migrations/                # Tablas relacionales y esquemas vectoriales
│   └── seeders/                   # Seeder inicial con usuarios, agentes por defecto y bases RAG de prueba
├── resources/
│   ├── css/                       # Stylesheets Tailwind con variantes Glassmorphism y temas oscuros
│   ├── js/                        # Scripts Alpine.js y renderizadores de gráficos
│   └── views/
│       ├── components/            # Componentes Blade reutilizables
│       ├── livewire/              # Plantillas Blade para los componentes Livewire del frontend
│       └── public/                # Layout principal de la Landing Page y Simulador
├── routes/
│   ├── web.php                    # Rutas del frontend acoplado (/ , /simulador, /chat)
│   └── console.php                # Comandos programados
└── tests/
    ├── Feature/                   # Tests de integración de Livewire, Filament y pipelines RAG
    └── Unit/                      # Tests unitarios para Chunking, Embeddings y Cosine Similarity
```

---

## 4. 🗄️ Esquema de Base de Datos y Modelos Eloquent

Los agentes de Antigravity deben implementar las siguientes migraciones y modelos de datos con sus respectivas relaciones:

```mermaid
erDiagram
    USERS ||--o{ CHAT_SESSIONS : creates
    AGENTS ||--o{ CHAT_SESSIONS : responds_in
    KNOWLEDGE_BASES ||--o{ DOCUMENTS : contains
    KNOWLEDGE_BASES }|--|{ AGENTS : linked_to
    DOCUMENTS ||--o{ DOCUMENT_CHUNKS : splits_into
    CHAT_SESSIONS ||--o{ CHAT_MESSAGES : contains
    CHAT_SESSIONS ||--o{ AGENT_LOGS : generates
```

### Detalle de Tablas y Columnas

#### `users`
* `id` (bigint, primary key)
* `name` (string)
* `email` (string, unique)
* `password` (string)
* `role` (enum: 'admin', 'developer', 'viewer', 'user')
* `timestamps`

#### `agents`
* `id` (bigint, primary key)
* `name` (string)
* `slug` (string, unique)
* `description` (text, nullable)
* `system_prompt` (longtext) — *Prompt base inyectado al modelo*
* `llm_provider` (string) — *ej. 'gemini', 'openai', 'anthropic'*
* `model_name` (string) — *ej. 'gemini-1.5-flash', 'gpt-4o'*
* `temperature` (decimal: 2,1) — *ej. 0.7*
* `top_p` (decimal: 2,1) — *ej. 0.9*
* `is_active` (boolean, default true)
* `tools_config` (json, nullable) — *Configuración de funciones invocables por el agente*
* `timestamps`

#### `knowledge_bases`
* `id` (bigint, primary key)
* `name` (string)
* `description` (text, nullable)
* `embedding_provider` (string) — *ej. 'gemini-text-embedding-004', 'openai-text-embedding-3-small'*
* `chunk_size` (integer, default 500)
* `chunk_overlap` (integer, default 50)
* `timestamps`

#### `agent_knowledge_base` (Pivot Table)
* `agent_id` (foreign key -> agents.id)
* `knowledge_base_id` (foreign key -> knowledge_bases.id)

#### `documents`
* `id` (bigint, primary key)
* `knowledge_base_id` (foreign key -> knowledge_bases.id, cascade delete)
* `title` (string)
* `file_path` (string)
* `mime_type` (string)
* `file_size` (integer)
* `status` (enum: 'pending', 'processing', 'indexed', 'failed')
* `total_chunks` (integer, default 0)
* `token_count` (integer, default 0)
* `error_message` (text, nullable)
* `timestamps`

#### `document_chunks`
* `id` (bigint, primary key)
* `document_id` (foreign key -> documents.id, cascade delete)
* `chunk_index` (integer)
* `content` (text)
* `embedding` (vector / json / text) — *Soporte nativo `vector(768)` / `vector(1536)` para PostgreSQL pgvector o array JSON para MySQL*
* `token_count` (integer)
* `metadata` (json, nullable) — *Página original, coordenadas, tags*
* `timestamps`

#### `chat_sessions`
* `id` (bigint, primary key)
* `uuid` (uuid, unique)
* `user_id` (foreign key -> users.id, nullable)
* `agent_id` (foreign key -> agents.id)
* `title` (string)
* `timestamps`

#### `chat_messages`
* `id` (bigint, primary key)
* `chat_session_id` (foreign key -> chat_sessions.id, cascade delete)
* `role` (enum: 'system', 'user', 'assistant', 'tool')
* `content` (longtext)
* `tokens_used` (integer, default 0)
* `latency_ms` (integer, default 0)
* `rag_context` (json, nullable) — *Lista de IDs de chunks y puntajes de cosimilitud recuperados*
* `timestamps`

#### `agent_logs`
* `id` (bigint, primary key)
* `chat_session_id` (foreign key -> chat_sessions.id, cascade delete)
* `agent_name` (string)
* `step_type` (string) — *ej. 'ORCHESTRATION', 'SEARCH_RETRIEVAL', 'WRITER_INFERENCE'*
* `input_payload` (json)
* `output_payload` (json)
* `execution_time_ms` (integer)
* `status` (enum: 'success', 'warning', 'error')
* `timestamps`

---

## 5. 🧩 Módulos Funcionales Detallados

### Módulo 1: Frontend Acoplado (Livewire 3/4 + Filament Components)

Los agentes de Antigravity construirán 3 interfaces reactivas en el frontend acoplado accesible sin o con autenticación:

#### 1.1. Simulador RAG Paso a Paso (`/simulador` o `Livewire\RagSimulator`)
* **Paso 1: Ingesta**: Selector interactivo de documentos o área de texto libre para ingresar contexto de prueba.
* **Paso 2: Chunking**: Visualización gráfica en tiempo real de cómo el texto se segmenta según el `chunk_size` y `chunk_overlap` configurados, resaltando tokens.
* **Paso 3: Embeddings**: Muestra de vectores numéricos truncados generados mediante la API de Embeddings (con barra de progreso animada).
* **Paso 4: Vector Search**: Simulación de una consulta de usuario donde se ejecuta la búsqueda vectorial de distancia coseno en la BD y se muestran las 3 fragmentos con mayor similitud (scores de 0.00 a 1.00).
* **Paso 5: Prompt Inyectado & Respuesta LLM**: Muestra el prompt final consolidado (System Prompt + Contexto RAG Recuperado + Pregunta) y la respuesta generada por el agente mediante streaming / mecanografiado.

#### 1.2. Visualizador Multi-Agente en Vivo (`/multi-agente` o `Livewire\MultiAgentFlow`)
* Panel con diagrama interactivo estilo nodo donde se observa la traza de ejecución:
  * **Agente Orquestador**: Analiza la intención de la consulta del usuario.
  * **Agente Buscador (Retriever)**: Realiza la búsqueda vectorial en la Base de Conocimiento.
  * **Agente Redactor (Writer)**: Sintetiza los hallazgos y genera el formato de respuesta final.
* Tarjetas de estado con luces neón (Pending, Executing, Done) y tiempos de respuesta por agente.

#### 1.3. Chat Playground (`/chat` o `Livewire\ChatPlayground`)
* Interfaz conversacional limpia estilo ChatGPT / Claude.
* Selector desplegable para cambiar de agente activo en caliente.
* Botón "Ver Contexto RAG Utilizado" por cada mensaje del asistente, abriendo un drawer lateral con los fragmentos recuperados de los documentos.

---

### Módulo 2: Panel Administrativo Filament (`/admin`)

El panel de administración construido con Filament contendrá las siguientes secciones y recursos:

#### 2.1. Recursos Filament (`app/Filament/Resources`)
* **`AgentResource`**: Formulario completo para gestionar agentes.
  * Tab 1: Configuración General (Nombre, Slug, Descripción, Estado).
  * Tab 2: Parámetros LLM (Proveedor, Modelo, Temperatura con Slider de 0.0 a 1.0, Top-P, System Prompt con editor Markdown).
  * Tab 3: Bases de Conocimiento asociadas (Multi-select / RelationManager).
* **`KnowledgeBaseResource`**:
  * Gestión de bases de datos de conocimiento RAG.
  * RelationManager para subir y procesar `Documents`.
  * Acción de tabla "Re-indexar Todo" que despacha un Job asíncrono para recalcular embeddings.
* **`DocumentResource`**:
  * Subida de archivos con FileUpload component.
  * Vista de detalle con tabla de `DocumentChunk` mostrando el texto recortado y su número de tokens.
* **`UserResource`**:
  * Integración con Filament Shield para asignación de Roles (Admin, Developer, Viewer).

#### 2.2. Widgets de Analítica y Logs (`app/Filament/Widgets`)
* **`TokenUsageStatsWidget`**: Tarjetas KPI que muestran tokens consumidos (Hoy, Últimos 7 días, Mes actual) y costo estimado en USD.
* **`LatencyChartWidget`**: Gráfico de líneas (ApexCharts / ChartJS via Filament) de tiempo de respuesta promedio (ms).
* **`AgentExecutionLogWidget`**: Tabla de auditoría en tiempo real con los registros de `agent_logs`, permitiendo filtrar por tipo de paso, estado y sesión.

---

### Módulo 3: Motor de Orquestación Backend (Servicios PHP & Jobs)

Los agentes deben implementar la lógica de negocio en la capa `app/Services/`:

1. **`ChunkingService`**:
   * Implementar algoritmos de división de texto por carácter, por párrafo y token-aware (usando aproximación de ~4 caracteres por token).
2. **`EmbeddingGeneratorService`**:
   * Cliente HTTP para interactuar con la API de Google Gemini (`text-embedding-004`) u OpenAI (`text-embedding-3-small`).
   * Manejo de reintentos con exponencial backoff ante rate-limits (HTTP 429).
3. **`VectorStoreService`**:
   * Abstracción mediante `VectorStoreInterface`.
   * Implementación para PostgreSQL `pgvector` (`SELECT *, embedding <=> '$vector' AS distance FROM document_chunks ORDER BY distance LIMIT $k`).
   * Implementación de respaldo para MySQL utilizando similitud de coseno en PHP o cálculos matemáticos almacenados.
4. **`RAGPipelineService`**:
   * Orquestador que une: `Consulta del usuario -> Generación de Vector Consulta -> Búsqueda top-K chunks -> Formateo de Prompt Augmentado -> Inferencia en LLM -> Registro de Logs & Mensajes`.
5. **`ProcessDocumentChunkingJob` (Laravel Queue Job)**:
   * Extrae el texto plano según el tipo de archivo (PDF via `smalot/pdfparser` o `pdftotext`, TXT, Markdown).
   * Genera los chunks y despacha las peticiones de embeddings en batches para no saturar los límites de velocidad de las APIs LLM.

---

## 6. 🔐 Seguridad, Permisos y Manejo de Errores

1. **Autenticación y Autorización**:
   * Uso de Sanctum / Guardias estándar de Laravel.
   * Modulo de Roles y Permisos con `spatie/laravel-permission` a través del plugin `filament/filament-shield`.
2. **Protección de Llaves API**:
   * Las claves de API (`GEMINI_API_KEY`, etc.) deben cargarse estrictamente desde variables de entorno `.env` y nunca almacenarse hardcodeadas.
3. **Sanitización de Entradas**:
   * Validación estricta de extensiones de archivos en la ingesta RAG (`.pdf`, `.txt`, `.md`, `.docx`).
   * Sanitización de texto para prevenir Inyección de Prompts destructivos.

---

## 7. 🧪 Plan de Pruebas y Criterios de Aceptación para Agentes Antigravity

Para declarar la construcción completa y correcta del sistema, los agentes Antigravity deberán ejecutar y pasar con éxito el siguiente plan de verificación:

### 1. Pruebas Unitarias (`php artisan test --testsuite=Unit`)
* **Test de Chunking**: Verificar que un texto de 2,000 caracteres se divida en los chunks esperados respetando el solape (`chunk_overlap`).
* **Test de Calculadora de Similitud Coseno**: Validar que el cálculo matemático de distancia coseno entre dos vectores idénticos retorne `1.0`.

### 2. Pruebas de Integración (`php artisan test --testsuite=Feature`)
* **Test de Ingesta RAG**: Subir un archivo de prueba en `KnowledgeBaseResource`, despachar el Job y confirmar la creación de registros en `documents` y `document_chunks`.
* **Test de Agente LLM**: Simular una llamada a la capa de inferencia con mocks del cliente HTTP y validar el guardado en `chat_messages` y `agent_logs`.
* **Test de Interfaz Livewire**: Comprobar que los componentes `RagSimulator` y `ChatPlayground` rindan correctamente en HTTP GET 200 y reaccionen a eventos emitidos por la UI.

---

## 8. 🚀 Guía de Ejecución para Agentes de Antigravity

1. **Fase 1: Estructuración y Modelado**: Crear las migraciones, modelos Eloquent con relaciones y Seeders iniciales.
2. **Fase 2: Servicios Core PHP**: Implementar los servicios en `app/Services/` (`ChunkingService`, `EmbeddingGeneratorService`, `VectorStoreService`, `RAGPipelineService`).
3. **Fase 3: Panel Administrativo Filament**: Configurar `FilamentPanelProvider`, generar los Resources de Agentes, Conocimiento, Documentos y los Widgets analíticos.
4. **Fase 4: Frontend Acoplado Livewire**: Crear los componentes Livewire `RagSimulator`, `MultiAgentFlow` y `ChatPlayground` con los estilos Tailwind Glassmorphism.
5. **Fase 5: Pruebas y Verificación**: Ejecutar la suite de tests y confirmar el correcto funcionamiento de colas y base de datos.
