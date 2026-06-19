# 🤖 Agentic RAG Lab

Agentic RAG Lab es una plataforma interactiva de alto rendimiento diseñada para la creación, supervisión y orquestación de agentes de Inteligencia Artificial potenciados con **RAG (Retrieval-Augmented Generation)**. La plataforma incluye una interfaz de usuario interactiva y una consola administrativa completa.

---

## 📐 Arquitectura del Sistema

La solución está construida utilizando una arquitectura desacoplada que sincroniza el frontend y el backend a través de una base de datos local compartida.

```mermaid
graph TD
    User([Usuario]) -->|Interactúa| Frontend[Vite + React Landing Page]
    Admin([Administrador]) -->|Administra| Backend[Python + Streamlit Dashboard]
    
    Frontend -->|Enlaces CTA| Backend
    Backend -->|CRUD & Guardado de Agentes| DB[(SQLite database.db)]
    Backend -->|Simula vectorización RAG| LLM[Modelos LLM - Gemini, GPT-4, Claude]
```

### ⚛️ Frontend (`/frontend`)
* **Core**: React.js y Vite.
* **Estilos**: Vanilla CSS con un enfoque en Dark Glassmorphism, bordes con degradados de neón y micro-animaciones fluidas.
* **Componentes clave**:
  * **Simulador RAG**: Permite a los usuarios visualizar los 5 pasos del procesamiento RAG (Ingesta, Chunking, Embeddings, Base Vectorial y Recuperación) de manera secuencial e interactiva.
  * **Showcase Multi-Agente**: Simulación en vivo que ilustra el paso de datos y tareas entre un Agente Orquestador, un Agente Buscador y un Agente Redactor.

### 🐍 Backend (`/backend`)
* **Core**: Python 3.9+ y Streamlit.
* **Estilos**: Inyección de CSS a través de `st.markdown` para emular la estética de cristal esmerilado y modo oscuro del frontend.
* **Funcionalidades**:
  * **Dashboard Analytics**: Métricas en tiempo real (usuarios activos, agentes y bases RAG vectorizadas), gráficos históricos de tráfico de tokens/chats con Altair, y bitácoras de logs del sistema.
  * **Gestión de Usuarios (CRUD)**: Formulario interactivo conectado a SQLite para buscar, registrar, modificar y eliminar usuarios con roles (Admin, Developer, Viewer).
  * **AI Agent Builder**: Panel interactivo para crear y eliminar chatbots. Incluye controles de temperatura del modelo, inyección de prompts de sistema, carga de archivos para base de conocimiento RAG (con visualización de tokens y chunking), y asignación de flujos multi-agente.

### 💾 Base de Datos (`/database.db`)
* Archivo SQLite3 compartido en la raíz del proyecto para sincronizar la persistencia de usuarios y configuraciones de agentes.

---

## 💻 Implementación en Local

### Requisitos Previos
* **Node.js** (versión 20 o superior recomendado)
* **Python** (versión 3.9 o superior)

### 1. Preparación del Backend
1. Navega al directorio del backend:
   ```bash
   cd backend
   ```
2. Crea e instala el entorno virtual (`venv`):
   ```bash
   python3 -m venv venv
   source venv/bin/activate
   pip install -r requirements.txt
   ```
3. Inicializa y siembra la base de datos de prueba:
   ```bash
   python3 database.py
   ```
4. Inicia el servidor de Streamlit:
   ```bash
   streamlit run app.py --server.port 8501
   ```
   *El panel backend estará disponible en `http://localhost:8501`.*

### 2. Preparación del Frontend
1. Navega al directorio del frontend:
   ```bash
   cd ../frontend
   ```
2. Instala los paquetes de Node:
   ```bash
   npm install
   ```
3. Ejecuta el servidor de desarrollo en el puerto 3000:
   ```bash
   npm run dev -- --port 3000 --host
   ```
   *La landing page estará disponible en `http://localhost:3000`.*

---

## 🌐 Despliegue en Producción (Plesk + Ubuntu)

Para producción en tu servidor Plesk, configuraremos dos subdominios independientes con SSL de Let's Encrypt:
* **Frontend**: `lab.tudominio.com` (Servido de forma estática ultrarrápida por Nginx).
* **Backend**: `admin.tudominio.com` (Servido a través de un proxy inverso hacia la aplicación de Streamlit ejecutándose como daemon de Linux).

> [!IMPORTANT]
> **Antes de compilar o subir los archivos**, asegúrate de reemplazar los enlaces hardcodeados de redirección local:
> * En `frontend/src/App.jsx` busca `http://localhost:8501` y cámbialo por `https://admin.tudominio.com`.
> * En `backend/app.py` busca `http://localhost:3000` y cámbialo por `https://lab.tudominio.com`.

### 1. Despliegue del Frontend (`lab.tudominio.com`)

1. Crea el subdominio `lab.tudominio.com` en tu panel Plesk.
2. Asegúrate de activar SSL de Let's Encrypt para el subdominio.
3. Compila el frontend localmente para generar la carpeta de distribución optimizada:
   ```bash
   cd frontend
   npm run build
   ```
   Esto generará una carpeta `dist/` en `frontend/dist`.
4. Sube todos los archivos dentro de la carpeta `dist/` al directorio raíz del subdominio en Plesk (usualmente `httpdocs/` de tu subdominio o `/var/www/vhosts/tudominio.com/lab.tudominio.com/`).
   * *Nginx servirá los archivos HTML/JS/CSS estáticos de manera directa y optimizada.*

---

### 2. Despliegue del Backend (`admin.tudominio.com`)

1. Crea el subdominio `admin.tudominio.com` en tu panel Plesk. Activa el certificado SSL correspondiente.
2. Sube la carpeta completa `/backend` y el archivo `database.db` a la ruta del subdominio en el servidor, por ejemplo en:
   `/var/www/vhosts/tudominio.com/admin.tudominio.com/backend`
3. Conéctate a tu servidor mediante SSH con privilegios y crea el entorno virtual en esa ruta:
   ```bash
   cd /var/www/vhosts/tudominio.com/admin.tudominio.com/backend
   python3 -m venv venv
   source venv/bin/activate
   pip install -r requirements.txt
   ```

#### Configurar Streamlit como un Servicio del Sistema (Systemd Daemon)
Para que el servidor de Streamlit se ejecute de forma permanente en segundo plano y se reinicie en caso de fallos, lo configuraremos como un servicio de Ubuntu:

1. Crea el archivo de servicio systemd con tu editor preferido (necesita `sudo`):
   ```bash
   sudo nano /etc/systemd/system/streamlit-backend.service
   ```
2. Pega la siguiente configuración (ajusta la ruta del usuario del sistema Plesk, ej. `franc` o el nombre de tu suscripción):
   ```ini
   [Unit]
   Description=Daemon Streamlit Backend para Agentic RAG Lab
   After=network.target

   [Service]
   User=franc
   WorkingDirectory=/var/www/vhosts/tudominio.com/admin.tudominio.com/backend
   ExecStart=/var/www/vhosts/tudominio.com/admin.tudominio.com/backend/venv/bin/streamlit run app.py --server.port 8501 --server.address 127.0.0.1
   Restart=always
   RestartSec=5

   [Install]
   WantedBy=multi-user.target
   ```
3. Guarda el archivo, recarga el daemon del sistema e inicia el servicio:
   ```bash
   sudo systemctl daemon-reload
   sudo systemctl enable streamlit-backend
   sudo systemctl start streamlit-backend
   ```
4. Puedes comprobar que esté funcionando correctamente con:
   ```bash
   sudo systemctl status streamlit-backend
   ```

#### Configurar el Proxy Inverso de Nginx en Plesk
Dado que Streamlit corre localmente en el puerto `8501`, debemos configurar Nginx en Plesk para redirigir el tráfico del subdominio `admin.tudominio.com` a ese puerto interno:

1. En el panel Plesk, ve a **Sitios web y dominios** > Selecciona `admin.tudominio.com` > **Configuración de Apache y Nginx**.
2. Ve a la sección **Directivas adicionales de Nginx**.
3. Pega la siguiente configuración para mapear las peticiones y habilitar los WebSockets (requeridos para la interactividad de Streamlit):
   ```nginx
   location / {
       proxy_pass http://127.0.0.1:8501;
       proxy_http_version 1.1;
       
       # Soporte indispensable para WebSockets
       proxy_set_header Upgrade $http_upgrade;
       proxy_set_header Connection "upgrade";
       
       # Encabezados de proxy estándar
       proxy_set_header Host $host;
       proxy_set_header X-Real-IP $remote_addr;
       proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
       proxy_set_header X-Forwarded-Proto $scheme;
       
       proxy_cache_bypass $http_upgrade;
       proxy_read_timeout 86400;
   }
   ```
4. Guarda los cambios. Plesk validará y recargará la configuración de Nginx.
5. ¡Listo! Accede a `https://admin.tudominio.com` en tu navegador para ver la consola administrativa funcionando con conexión SSL y WebSockets sobre Plesk.
