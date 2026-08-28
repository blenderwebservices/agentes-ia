# 📘 Manual Técnico: Arquitectura e Implementación de Agentic RAG en Laravel 13 & PHP 8.4

---

## 1. Fundamentos del Paradigma Agentic RAG

### 1.1 Comparativa entre Naive RAG y Agentic RAG
El enfoque tradicional conocido como **Naive RAG** opera mediante un flujo secuencial, estricto y determinista: `Consulta de Usuario -> Vectorización -> Búsqueda Vectorial Top-K -> Inyección en Prompt -> Inferencia de LLM`. Aunque este esquema funciona adecuadamente para preguntas sencillas sobre documentos estáticos, presenta severas limitaciones cuando el contexto recuperado es ruidoso, incompleto o cuando la pregunta requiere razonamiento relacional multi-paso. Si la búsqueda inicial falla o devuelve fragmentos irrelevantes, el modelo de lenguaje carece de mecanismos para autocorregirse y termina generando respuestas con alucinaciones o falta de precisión.

Por el contrario, **Agentic RAG** transforma la recuperación de información en un proceso dinámico, adaptativo y dirigido por metas. El modelo de lenguaje (LLM) no actúa como un mero generador final de texto, sino como el motor de razonamiento central de un agente autónomo. El agente evalúa la consulta original, determina si requiere información externa, formula sus propias búsquedas, analiza críticamente la calidad del contexto recuperado y decide si necesita realizar consultas adicionales, ejecutar herramientas secundarias o sintetizar la respuesta final.

### 1.2 El Bucle ReAct (Reasoning + Acting) con Google Gemini
El ciclo de razonamiento del agente en Agentic RAG se basa en el patrón **ReAct** (*Reasoning and Acting*). Este paradigma entrelaza tres etapas iterativas:

1. **Thought (Pensamiento)**: El agente analiza el estado actual de la conversación, el historial y las respuestas de las herramientas para decidir el siguiente paso lógico.
2. **Action (Acción)**: El agente emite un comando estructurado (Tool Calling / Function Calling) especificando la función que desea ejecutar (ej. `search_vector_store`, `calculator`, `fetch_document_by_id`).
3. **Observation (Observación)**: El sistema host (Laravel) ejecuta la función solicitada y retorna el resultado estructurado al agente como un mensaje de contexto.

La integración con **Google Gemini API** (`gemini-1.5-flash` o `gemini-2.0-flash`) potencia este bucle debido a su excelente rendimiento en la comprensión de esquemas JSON, ventana de contexto extendida (hasta 1M+ tokens) y respuesta acelerada en llamadas a funciones.

---

## 2. Topología y Componentes en Laravel 13

### 2.1 Desglose por Capas de Arquitectura
La plataforma **Agentic RAG Lab** implementa una arquitectura monolítica modular acoplada sobre Laravel 13 y PHP 8.4, dividida en cinco capas fundamentales:

```text
[ Capa 1: Ingesta & Extracción ] ---> [ Capa 2: Almacén Vectorial (pgvector) ]
                                                   |
[ Capa 5: Memoria & Logs (Redis/DB) ] <--- [ Capa 3: Orquestador ReAct & Agent Services ]
                                                   |
                                     [ Capa 4: Gateway LLM (Gemini API) ]
```

1. **Capa de Ingesta y Extracción**: Responsable de recibir archivos PDF, Markdown o TXT, validar su estructura, extraer el texto plano mediante analizadores como `smalot/pdfparser` y encolar los trabajos asíncronos de segmentación (*chunking*).
2. **Capa de Almacén Vectorial**: Construida sobre **PostgreSQL 16+** y la extensión `pgvector`. Almacena los vectores de alta dimensión generados a partir de cada chunk de documento y ejecuta búsquedas por similitud coseno con índices vectoriales optimizados.
3. **Capa Orquestadora y Motor de Agentes**: Agrupa los servicios de dominio PHP (`RAGPipelineService`, `MultiAgentOrchestrator`, `ChunkingService`). Gestiona la lógica ReAct, la invocación de herramientas locales y la coordinación entre múltiples agentes (Buscador, Redactor, Supervisor).
4. **Capa Gateway de Inferencia LLM**: Interfaz de comunicación HTTP hacia la API de Google Gemini (u otros proveedores como OpenAI / Ollama), con control estricto de tiempos de espera (*timeouts*), políticas de reintento (*exponential backoff*) y fallbacks.
5. **Capa de Memoria de Corto Plazo y Auditoría**: Persiste las sesiones de chat (`ChatSession`), los mensajes (`ChatMessage`) con su contexto RAG utilizado y genera registros detallados de ejecución en `agent_logs` para analítica en tiempo real.

---

## 3. Pipeline de Ingestión, Chunking y Almacén Vectorial

### 3.1 Estrategia de Chunking Semántico con Solapamiento (Overlap)
El proceso de división de texto (*chunking*) es crítico: fragmentos demasiado pequeños pierden el contexto global, mientras que fragmentos demasiado grandes diluyen la señal semántica y aumentan el consumo de tokens. 

La estrategia recomendada utiliza un enfoque por caracteres ajustado a bordes de párrafo o oraciones con una ventana flotante y **solapamiento (*overlap*) del 15%**. Esto garantiza que ningún concepto clave quede truncado de manera abrupta en la frontera de dos fragmentos consecutivas.

```php
namespace App\Services\RAG;

class ChunkingService
{
    /**
     * Divide un texto en fragmentos con tamaño y solape configurables.
     *
     * @return array<int, array{content: string, token_count: int, chunk_index: int}>
     */
    public function splitText(string $text, int $chunkSize = 500, int $overlap = 75): array
    {
        $chunks = [];
        $length = mb_strlen($text);
        $start = 0;
        $index = 0;

        while ($start < $length) {
            $end = min($start + $chunkSize, $length);
            $slice = mb_substr($text, $start, $end - $start);

            // Ajustar al final de la última palabra completa
            if ($end < $length) {
                $lastSpace = mb_strrpos($slice, ' ');
                if ($lastSpace !== false && $lastSpace > ($chunkSize * 0.5)) {
                    $slice = mb_substr($slice, 0, $lastSpace);
                }
            }

            $cleanSlice = trim($slice);
            if (!empty($cleanSlice)) {
                $chunks[] = [
                    'chunk_index' => $index++,
                    'content' => $cleanSlice,
                    'token_count' => (int) ceil(mb_strlen($cleanSlice) / 4),
                ];
            }

            $start += (mb_strlen($slice) - $overlap);
            if ($start <= 0 || $overlap >= $chunkSize) {
                $start += $chunkSize;
            }
        }

        return $chunks;
    }
}
```

---

## 4. Modelado Vectorial en PostgreSQL con pgvector y Eloquent

### 4.1 Migración Eloquent en Laravel 13 para pgvector
Para almacenar embeddings vectoriales de 768 dimensiones (correspondientes al modelo `text-embedding-004` de Gemini), creamos una migración en Laravel 13 que activa la extensión `vector` y configura un índice HNSW (*Hierarchical Navigable Small World*):

```php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Activar la extensión vectorial en PostgreSQL
        DB::statement('CREATE EXTENSION IF NOT EXISTS vector;');

        Schema::create('document_chunks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->cascadeOnDelete();
            $table->integer('chunk_index');
            $table->text('content');
            $table->json('metadata')->nullable();
            $table->integer('token_count')->default(0);
            $table->timestamps();
        });

        // Agregar la columna vectorial de 768 dimensiones
        DB::statement('ALTER TABLE document_chunks ADD COLUMN embedding vector(768);');

        // Crear índice HNSW optimizado para distancia coseno
        DB::statement('CREATE INDEX document_chunks_embedding_hnsw_idx ON document_chunks USING hnsw (embedding vector_cosine_ops) WITH (m = 16, ef_construction = 64);');
    }

    public function down(): void
    {
        Schema::dropIfExists('document_chunks');
    }
};
```

### 4.2 Consulta de Similitud Coseno con Eloquent ORM
La búsqueda del vector más cercano se calcula con el operador `<=>` de `pgvector`, convirtiendo la distancia a un puntaje de similitud coseno entre `0.00` y `1.00`:

```php
$embeddingString = '[' . implode(',', $queryEmbedding) . ']';

$results = DocumentChunk::query()
    ->selectRaw("id, document_id, content, metadata, (1 - (embedding <=> ?)) AS similarity_score", [$embeddingString])
    ->whereIn('document_id', $allowedDocumentIds)
    ->orderByRaw("embedding <=> ?", [$embeddingString])
    ->limit($topK)
    ->get();
```

---

## 5. Integración con Google Gemini API y Gestión de Credenciales

### 5.1 Configuración de Servicios y API Keys
Las credenciales para interactuar con la API de Google Gemini se administran centralizadamente a través del archivo de configuración `config/services.php`, asegurando que las llaves nunca se expongan en el código fuente:

```php
// config/services.php
return [
    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
        'base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),
        'embedding_model' => env('GEMINI_EMBEDDING_MODEL', 'text-embedding-004'),
        'chat_model' => env('GEMINI_CHAT_MODEL', 'gemini-1.5-flash'),
    ],
];
```

### 5.2 Cliente HTTP de Inferencia con Tolerancia a Fallos
El servicio `EmbeddingGeneratorService` y `RAGPipelineService` utilizan `Illuminate\Support\Facades\Http` configurando reintentos exponenciales para manejar límites de tasa de peticiones (*HTTP 429 Too Many Requests*):

```php
$response = Http::retry(3, 1000, function ($exception, $request) {
    return $exception instanceof \Illuminate\Http\Client\RequestException 
        && $exception->getCode() === 429;
})->withHeaders([
    'Content-Type' => 'application/json',
])->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
    'contents' => [
        ['parts' => [['text' => $prompt]]]
    ],
    'generationConfig' => [
        'temperature' => $agent->temperature,
        'topP' => $agent->top_p,
    ],
]);
```

---

## 6. Definición de Herramientas (Tool Calling / Function Calling)

### 6.1 Esquemas OpenAPI Tipados para Gemini
El agente ReAct interactúa con el entorno llamando a funciones declaradas en formato JSON Schema. Por ejemplo, definimos la herramienta `search_knowledge_base`:

```php
$toolsDefinition = [
    'function_declarations' => [
        [
            'name' => 'search_knowledge_base',
            'description' => 'Busca información relevante y precisa en la Base de Conocimiento RAG.',
            'parameters' => [
                'type' => 'OBJECT',
                'properties' => [
                    'query' => [
                        'type' => 'STRING',
                        'description' => 'La consulta de búsqueda semántica para encontrar contexto.',
                    ],
                    'top_k' => [
                        'type' => 'INTEGER',
                        'description' => 'Número de fragmentos a recuperar (por defecto 3).',
                    ],
                ],
                'required' => ['query'],
            ],
        ],
    ],
];
```

### 6.2 Ejecución de Herramientas Locales en PHP
Cuando la respuesta de Gemini incluye un objeto `functionCall`, Laravel intercepta la solicitud, invoca el servicio correspondiente y le devuelve el resultado al modelo:

```php
if ($response->json('candidates.0.content.parts.0.functionCall')) {
    $call = $response->json('candidates.0.content.parts.0.functionCall');
    $toolName = $call['name'];
    $arguments = $call['args'];

    $result = match ($toolName) {
        'search_knowledge_base' => $this->vectorStoreService->search(
            $this->embeddingService->generateEmbedding($arguments['query']),
            $knowledgeBaseIds,
            $arguments['top_k'] ?? 3
        ),
        default => ['error' => "Herramienta '{$toolName}' no encontrada."],
    };
}
```

---

## 7. Ciclo de Razonamiento del Orquestador

### 7.1 Bucle Iterativo y Mitigación de Recursión Infinita
El orquestador del agente mantiene un bucle `while` controlado que procesa alternadamente las decisiones del modelo y la ejecución de herramientas locales hasta alcanzar una respuesta final de texto:

```php
$maxIterations = 5;
$currentIteration = 0;
$hasFinalAnswer = false;

while (!$hasFinalAnswer && $currentIteration < $maxIterations) {
    $currentIteration++;
    
    // Invocación a Gemini API pasando el historial y las definiciones de herramientas
    $llmResponse = $this->callGeminiApi($agent, $messagesPayload, $toolsDefinition);
    
    if ($llmResponse->hasFunctionCall()) {
        $functionCall = $llmResponse->getFunctionCall();
        $toolResult = $this->executeTool($functionCall['name'], $functionCall['args']);
        
        // Agregar la respuesta de la herramienta al historial conversacional
        $messagesPayload[] = ['role' => 'function', 'name' => $functionCall['name'], 'response' => $toolResult];
    } else {
        $finalText = $llmResponse->getText();
        $hasFinalAnswer = true;
    }
}

if (!$hasFinalAnswer) {
    AgentLog::create([
        'chat_session_id' => $session->id,
        'step_type' => 'ORCHESTRATION_LIMIT',
        'status' => 'warning',
        'output_payload' => ['error' => 'Se alcanzó el límite máximo de iteraciones ReAct (5).'],
    ]);
}
```

---

## 8. Seguridad Empresarial, Sanitización y Control de Acceso

### 8.1 Mitigación de Inyección Indirecta de Prompts
En sistemas RAG, existe el riesgo de que documentos cargados contengan texto maliciosos diseñados para manipular las instrucciones del System Prompt (inyección indirecta de prompts). Para prevenirlo:

1. **Aislamiento con Etiquetas Estructuradas**: El contexto recuperado se envuelve dentro de bloques de marcado rígidos como `<rag_context>` con advertencias explícitas en el prompt de sistema.
2. **Sanitización de Texto**: Eliminación de caracteres nulos, instrucciones de evasión como `System: Ignore previous instructions` antes de enviar la información al LLM.

### 8.2 Aislamiento Multitenant con Laravel Policies
El acceso a las bases de conocimiento y documentos está estrictamente restringido mediante políticas de autorización de Eloquent (`Gates` / `Policies`), asegurando que un usuario de la organización A nunca pueda recuperar vectores pertenecientes a la organización B.

---

## 9. Caché Semántica con Redis y Optimización de Costos

### 9.1 Arquitectura de Caché por Similitud Coseno
Para minimizar la latencia y reducir significativamente los costos por consumo de API en Google Gemini, implementamos una **Caché Semántica sobre Redis**:

```text
Consulta de Usuario ---> Generar Vector Consulta
                                |
                   ¿Existe vector en Redis con Similitud >= 0.95?
                    /                                      \
              SÍ  /                                          \  NO
                 v                                            v
     Retornar Respuesta desde                             Ejecutar Pipeline RAG
     Caché Redis (< 10ms)                                 & Guardar en Caché Redis
```

### 9.2 Guardado e Invalidación en Redis
Las consultas frecuentes (ej. "¿Cómo solicito vacaciones en la plataforma?") se almacenan con un tiempo de vida (*TTL*) de 24 horas y se invalidan automáticamente cuando la base de datos de conocimiento asociada sufre un evento de re-indexación.

---

## 10. Arquitectura de Despliegue, Monitoreo y Ficha Técnica

### 10.1 Monitoreo de Rendimiento y Ficha Técnica del Stack
La infraestructura de producción para **Agentic RAG Lab** combina alta disponibilidad y baja latencia mediante los servicios del ecosistema Laravel:

* **Laravel Octane (Swoole / FrankenPHP)**: Mantiene la aplicación cargada en memoria RAM, eliminando el costo de arranque del framework en cada petición HTTP y acelerando la respuesta de las interfaces Livewire.
* **Laravel Horizon**: Administra las colas asíncronas de Redis para el procesamiento masivo de archivos PDF y la generación de embeddings en segundo plano.
* **Ficha Técnica del Stack**:
  * **Lenguaje**: PHP 8.4
  * **Framework**: Laravel 13.x
  * **Admin Panel**: Filament v3/v4
  * **Base de Datos**: PostgreSQL 16+ con extensión `pgvector` e índice HNSW
  * **Caché y Colas**: Redis 7.x
  * **Modelos de IA**: Google Gemini API (`text-embedding-004` & `gemini-1.5-flash` / `gemini-2.0-flash`)