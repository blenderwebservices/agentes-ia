import streamlit as st
import pandas as pd
import altair as alt
import database as db
from datetime import datetime

# Page configuration
st.set_page_config(
    page_title="Agentic RAG Lab | Admin Console",
    page_icon="🤖",
    layout="wide",
    initial_sidebar_state="expanded",
)

# Initialize database
try:
    db.init_db()
except Exception as e:
    pass

# Custom CSS for dark glassmorphism and stunning aesthetics
st.markdown("""
<style>
    /* Main background */
    .stApp {
        background: linear-gradient(135deg, #0B0F19 0%, #111827 100%);
        color: #F8FAFC;
        font-family: 'Outfit', 'Inter', sans-serif;
    }
    
    /* Sidebar styling */
    [data-testid="stSidebar"] {
        background-color: rgba(17, 24, 39, 0.95);
        border-right: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    /* Glassmorphic card styling */
    .glass-card {
        background: rgba(30, 41, 59, 0.45);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 24px;
        backdrop-filter: blur(12px);
        margin-bottom: 20px;
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
    }
    
    .glass-card-header {
        font-size: 1.2rem;
        font-weight: 600;
        color: #00F2FE;
        margin-bottom: 12px;
    }
    
    .metric-value {
        font-size: 2.2rem;
        font-weight: 700;
        background: linear-gradient(90deg, #00F2FE 0%, #4FACFE 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin: 8px 0;
    }
    
    .metric-label {
        font-size: 0.85rem;
        color: #94A3B8;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    /* Titles and text gradient */
    h1, h2, h3 {
        color: #F8FAFC !important;
        font-weight: 700 !important;
    }
    .gradient-text {
        background: linear-gradient(90deg, #00F2FE 0%, #4FACFE 50%, #A259FF 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    /* Button styles */
    .stButton>button {
        background: linear-gradient(90deg, #00F2FE 0%, #4FACFE 100%) !important;
        color: #0B0F19 !important;
        font-weight: 600 !important;
        border: none !important;
        border-radius: 8px !important;
        padding: 8px 20px !important;
        transition: all 0.3s ease !important;
        box-shadow: 0 4px 15px rgba(0, 242, 254, 0.2) !important;
    }
    .stButton>button:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 20px rgba(0, 242, 254, 0.4) !important;
        opacity: 0.95 !important;
    }
    
    /* Input field borders and background */
    .stTextInput>div>div>input, .stTextArea>div>div>textarea, .stSelectbox>div>div {
        background-color: rgba(30, 41, 59, 0.7) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: #F8FAFC !important;
        border-radius: 8px !important;
    }
    .stTextInput>div>div>input:focus, .stTextArea>div>div>textarea:focus {
        border-color: #00F2FE !important;
        box-shadow: 0 0 8px rgba(0, 242, 254, 0.3) !important;
    }

    /* Hide standard Streamlit header/footer */
    header, footer {
        visibility: hidden !important;
    }
    
    /* Sidebar back links styling */
    .back-btn {
        display: inline-block;
        padding: 8px 16px;
        background: rgba(255, 255, 255, 0.05);
        color: #F8FAFC;
        text-decoration: none;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
        margin-bottom: 20px;
        text-align: center;
        width: 100%;
    }
    .back-btn:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: #00F2FE;
    }
</style>
""", unsafe_allow_html=True)

# Sidebar Design
st.sidebar.markdown("""
<div style="text-align: center; padding: 10px 0;">
    <h2 style="margin: 0; color: #F8FAFC; font-weight:800; font-size: 1.6rem;">
        🤖 <span style="background: linear-gradient(90deg, #00F2FE 0%, #4FACFE 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Agentic RAG</span>
    </h2>
    <p style="color: #64748B; font-size: 0.85rem; margin-top: 5px; margin-bottom: 20px;">Consola de Administración</p>
</div>
""", unsafe_allow_html=True)

# Home redirection link
st.sidebar.markdown(f'<a href="http://localhost:3000" target="_blank" class="back-btn">⬅️ Regresar al Landing Page</a>', unsafe_allow_html=True)

menu = st.sidebar.radio(
    "Navegación",
    ["📊 Dashboard Analytics", "👥 Gestión de Usuarios", "⚙️ Constructor de Agentes AI"],
    index=0
)

st.sidebar.markdown("""
<hr style="border: 0; border-top: 1px solid rgba(255, 255, 255, 0.08); margin: 25px 0;">
<div style="font-size: 0.8rem; color: #64748B; padding: 0 10px;">
    <strong>Motor RAG:</strong> Activo<br>
    <strong>Base de Datos:</strong> SQLite (Local)<br>
    <strong>Versión:</strong> 1.0.0
</div>
""", unsafe_allow_html=True)

# Main Title Area
st.markdown("""
<div style="margin-bottom: 30px;">
    <h1 style="margin: 0;"><span class="gradient-text">Agentic RAG Platform</span></h1>
    <p style="color: #94A3B8; margin-top: 5px;">Supervisa, configura y escala tus agentes de Inteligencia Artificial.</p>
</div>
""", unsafe_allow_html=True)

# ----------------- MENU: DASHBOARD ANALYTICS -----------------
if menu == "📊 Dashboard Analytics":
    users = db.get_users()
    agents = db.get_agents()
    
    total_users = len(users)
    active_users = len([u for u in users if u["status"] == "Active"])
    total_agents = len(agents)
    active_agents = len([a for a in agents if a["status"] == "Active"])
    rag_docs = len([a for a in agents if a["rag_source"] != ""])
    
    # KPI Row
    col1, col2, col3 = st.columns(3)
    with col1:
        st.markdown(f"""
        <div class="glass-card">
            <div class="metric-label">Usuarios Totales / Activos</div>
            <div class="metric-value">{total_users} <span style="font-size:1.2rem; color:#64748B;">/ {active_users}</span></div>
            <div style="font-size: 0.8rem; color: #4FACFE;">🟢 Sincronizado en tiempo real</div>
        </div>
        """, unsafe_allow_html=True)
    with col2:
        st.markdown(f"""
        <div class="glass-card">
            <div class="metric-label">Agentes AI Creados</div>
            <div class="metric-value">{total_agents} <span style="font-size:1.2rem; color:#64748B;">/ {active_agents} Activos</span></div>
            <div style="font-size: 0.8rem; color: #00F2FE;">🤖 Listos para responder</div>
        </div>
        """, unsafe_allow_html=True)
    with col3:
        st.markdown(f"""
        <div class="glass-card">
            <div class="metric-label">Bases RAG Enlazadas</div>
            <div class="metric-value">{rag_docs} <span style="font-size:1.2rem; color:#64748B;">Documentos</span></div>
            <div style="font-size: 0.8rem; color: #A259FF;">📚 Vectorizados en Base Local</div>
        </div>
        """, unsafe_allow_html=True)

    # Main Visual Grid
    c_left, c_right = st.columns([2, 1])
    
    with c_left:
        st.markdown('<div class="glass-card-header">📊 Tráfico de Chats de Agentes (Últimos 10 Días)</div>', unsafe_allow_html=True)
        # Generate dummy traffic chart data
        dates = pd.date_range(end=datetime.today(), periods=10).strftime('%Y-%m-%d').tolist()
        chats_count = [120, 145, 130, 160, 210, 195, 230, 270, 310, 345]
        token_usage = [240, 290, 260, 320, 420, 390, 460, 540, 620, 690] # in thousands
        
        df_chart = pd.DataFrame({
            'Fecha': dates * 2,
            'Métrica': ['Chats Realizados'] * 10 + ['Tokens Usados (K)'] * 10,
            'Cantidad': chats_count + token_usage
        })
        
        chart = alt.Chart(df_chart).mark_line(point=True, strokeWidth=3).encode(
            x='Fecha:T',
            y='Cantidad:Q',
            color=alt.Color('Métrica:N', scale=alt.Scale(domain=['Chats Realizados', 'Tokens Usados (K)'], range=['#00F2FE', '#A259FF'])),
            tooltip=['Fecha:T', 'Métrica:N', 'Cantidad:Q']
        ).properties(
            height=300
        ).configure_view(
            strokeOpacity=0
        ).configure_axis(
            gridColor='rgba(255, 255, 255, 0.05)',
            labelColor='#94A3B8',
            titleColor='#94A3B8'
        ).configure_legend(
            labelColor='#F8FAFC',
            titleColor='#F8FAFC'
        )
        st.altair_chart(chart, use_container_width=True)

    with c_right:
        st.markdown('<div class="glass-card-header">🧬 Modelos Utilizados</div>', unsafe_allow_html=True)
        # Model distribution chart
        if total_agents > 0:
            models_list = [a["model"] for a in agents]
            model_counts = pd.Series(models_list).value_counts().reset_index()
            model_counts.columns = ['Modelo', 'Cantidad']
            
            donut_chart = alt.Chart(model_counts).mark_arc(innerRadius=50).encode(
                theta=alt.Theta(field="Cantidad", type="quantitative"),
                color=alt.Color(field="Modelo", type="nominal", scale=alt.Scale(range=['#00F2FE', '#4FACFE', '#A259FF', '#FF007F'])),
                tooltip=['Modelo', 'Cantidad']
            ).properties(
                height=300
            ).configure_legend(
                labelColor='#F8FAFC',
                titleColor='#F8FAFC'
            )
            st.altair_chart(donut_chart, use_container_width=True)
        else:
            st.info("Crea agentes en la pestaña de Configuración para visualizar los modelos.")

    # Recent Logs / Activity Feed
    st.markdown('<div class="glass-card-header">🕒 Bitácora de Eventos Recientes</div>', unsafe_allow_html=True)
    logs = [
        {"time": "Hace 2 mins", "agent": "Soporte Clientes RAG", "event": "Consulta respondida sobre 'política de reembolsos' en 1.2s", "status": "Success"},
        {"time": "Hace 15 mins", "agent": "Analista de Ventas", "event": "Archivo 'reporte_ventas_2025.csv' analizado y resumido", "status": "Success"},
        {"time": "Hace 1 hora", "agent": "Redactor Creativo", "event": "Generación de campaña de correo electrónico", "status": "Success"},
        {"time": "Hace 3 horas", "agent": "Sistema", "event": "Base de datos vectorizada con éxito - 45 chunks indexados", "status": "System"},
    ]
    
    for l in logs:
        badge_color = "#00F2FE" if l["status"] == "Success" else "#A259FF"
        st.markdown(f"""
        <div style="background: rgba(255, 255, 255, 0.02); border-left: 3px solid {badge_color}; padding: 12px 18px; margin-bottom: 8px; border-radius: 0 8px 8px 0; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <span style="font-weight: 600; color: #F8FAFC;">{l['agent']}</span> - <span style="color: #94A3B8;">{l['event']}</span>
            </div>
            <div style="font-size: 0.8rem; color: #64748B; font-style: italic;">{l['time']}</div>
        </div>
        """, unsafe_allow_html=True)

# ----------------- MENU: USER MANAGEMENT (CRUD) -----------------
elif menu == "👥 Gestión de Usuarios":
    st.markdown("### Directorio de Usuarios")
    
    users = db.get_users()
    df_users = pd.DataFrame(users)
    
    col_search, col_role, col_status = st.columns([2, 1, 1])
    with col_search:
        search_query = st.text_input("🔍 Buscar usuario por nombre o email", "")
    with col_role:
        role_filter = st.selectbox("Rol", ["Todos", "Admin", "Developer", "Viewer"])
    with col_status:
        status_filter = st.selectbox("Estado", ["Todos", "Active", "Inactive"])
        
    # Filtering logic
    filtered_users = users
    if search_query:
        filtered_users = [u for u in filtered_users if search_query.lower() in u["name"].lower() or search_query.lower() in u["email"].lower()]
    if role_filter != "Todos":
        filtered_users = [u for u in filtered_users if u["role"] == role_filter]
    if status_filter != "Todos":
        filtered_users = [u for u in filtered_users if u["status"] == status_filter]
        
    # Render Users Table in beautiful styled containers
    if filtered_users:
        for u in filtered_users:
            status_badge = "🟢 Activo" if u["status"] == "Active" else "🔴 Inactivo"
            st.markdown(f"""
            <div style="background: rgba(30, 41, 59, 0.3); border: 1px solid rgba(255, 255, 255, 0.05); padding: 15px 25px; border-radius: 12px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h4 style="margin: 0; color: #F8FAFC;">{u['name']}</h4>
                    <span style="color: #64748B; font-size: 0.85rem;">{u['email']}</span>
                </div>
                <div style="display: flex; gap: 30px; align-items: center;">
                    <div style="background: rgba(79, 172, 254, 0.1); color: #4FACFE; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">{u['role']}</div>
                    <div style="font-size: 0.85rem; font-weight: 500;">{status_badge}</div>
                    <div style="color: #64748B; font-size: 0.8rem;">{u['created_at'].split()[0]}</div>
                </div>
            </div>
            """, unsafe_allow_html=True)
    else:
        st.warning("No se encontraron usuarios coincidentes.")

    # CRUD Operations Accordion
    st.markdown("<br><hr style='border-top:1px solid rgba(255,255,255,0.08);'><br>", unsafe_allow_html=True)
    
    tab_create, tab_update, tab_delete = st.tabs(["➕ Registrar Usuario", "✏️ Editar Usuario", "🗑️ Eliminar Usuario"])
    
    with tab_create:
        with st.form("add_user_form", clear_on_submit=True):
            st.write("Registra un nuevo usuario en la base de datos central.")
            c_name, c_email = st.columns(2)
            with c_name:
                new_name = st.text_input("Nombre Completo")
            with c_email:
                new_email = st.text_input("Correo Electrónico")
                
            c_role, c_stat = st.columns(2)
            with c_role:
                new_role = st.selectbox("Rol del Usuario", ["Developer", "Admin", "Viewer"], key="create_role")
            with c_stat:
                new_status = st.selectbox("Estado Inicial", ["Active", "Inactive"], key="create_status")
                
            submit_create = st.form_submit_button("Crear Usuario")
            if submit_create:
                if not new_name or not new_email:
                    st.error("Por favor completa todos los campos.")
                elif "@" not in new_email:
                    st.error("Dirección de correo electrónico inválida.")
                else:
                    success = db.add_user(new_name, new_email, new_role, new_status)
                    if success:
                        st.success(f"Usuario {new_name} registrado exitosamente.")
                        st.rerun()
                    else:
                        st.error("El correo electrónico ya se encuentra registrado.")
                        
    with tab_update:
        if users:
            user_options = {f"{u['name']} ({u['email']})": u for u in users}
            selected_user_str = st.selectbox("Selecciona el usuario a editar", list(user_options.keys()))
            selected_user = user_options[selected_user_str]
            
            with st.form("edit_user_form"):
                st.write(f"Modificando datos de: **{selected_user['name']}**")
                e_name = st.text_input("Nombre Completo", value=selected_user["name"])
                e_email = st.text_input("Correo Electrónico", value=selected_user["email"])
                
                ec_role, ec_stat = st.columns(2)
                # Map role/status to correct default indices
                role_index = ["Developer", "Admin", "Viewer"].index(selected_user["role"]) if selected_user["role"] in ["Developer", "Admin", "Viewer"] else 0
                status_index = ["Active", "Inactive"].index(selected_user["status"]) if selected_user["status"] in ["Active", "Inactive"] else 0
                
                with ec_role:
                    e_role = st.selectbox("Rol del Usuario", ["Developer", "Admin", "Viewer"], index=role_index, key="edit_role")
                with ec_stat:
                    e_status = st.selectbox("Estado", ["Active", "Inactive"], index=status_index, key="edit_status")
                    
                submit_edit = st.form_submit_button("Guardar Cambios")
                if submit_edit:
                    if not e_name or not e_email:
                        st.error("Los campos no pueden estar vacíos.")
                    else:
                        success = db.update_user(selected_user["id"], e_name, e_email, e_role, e_status)
                        if success:
                            st.success("Información de usuario actualizada.")
                            st.rerun()
                        else:
                            st.error("Error al actualizar. Posible correo duplicado.")
        else:
            st.info("No hay usuarios para editar.")

    with tab_delete:
        if users:
            user_del_options = {f"{u['name']} ({u['email']})": u for u in users}
            selected_del_str = st.selectbox("Selecciona el usuario a eliminar", list(user_del_options.keys()))
            selected_del = user_del_options[selected_del_str]
            
            st.warning(f"¿Estás seguro de que deseas eliminar permanentemente a **{selected_del['name']}**? Esta acción no se puede deshacer.")
            if st.button("Confirmar Eliminación"):
                db.delete_user(selected_del["id"])
                st.success("Usuario eliminado correctamente.")
                st.rerun()
        else:
            st.info("No hay usuarios para eliminar.")

# ----------------- MENU: AI AGENT BUILDER -----------------
elif menu == "⚙️ Constructor de Agentes AI":
    st.markdown("### Agentes y Chatbots Actuales")
    
    agents = db.get_agents()
    
    # Grid of agents
    if agents:
        cols = st.columns(3)
        for i, a in enumerate(agents):
            col = cols[i % 3]
            with col:
                rag_badge = f"📂 RAG: {a['rag_source']}" if a['rag_source'] else "⚡ RAG: Inactivo"
                status_color = "#00F2FE" if a['status'] == "Active" else "#64748B"
                
                col.markdown(f"""
                <div class="glass-card" style="min-height: 320px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <span style="color: {status_color}; font-weight: 700; font-size: 1.1rem;">{a['name']}</span>
                            <span style="font-size:0.75rem; background:rgba(255,255,255,0.06); padding:2px 8px; border-radius:12px; color:#94A3B8;">{a['model']}</span>
                        </div>
                        <div style="font-size:0.8rem; color:#64748B; margin-bottom: 12px;">{rag_badge}</div>
                        <p style="font-size: 0.85rem; color: #E2E8F0; line-height: 1.4; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical;">
                            <strong>System Prompt:</strong> {a['system_prompt']}
                        </p>
                    </div>
                    <div style="margin-top: 15px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 10px; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size:0.8rem; color:#94A3B8;">Temp: {a['temperature']}</span>
                        <span style="font-size:0.8rem; font-weight:600; color:{status_color};">{a['status']}</span>
                    </div>
                </div>
                """, unsafe_allow_html=True)
                
                # Delete button helper
                if col.button("Eliminar Agente", key=f"del_ag_{a['id']}"):
                    db.delete_agent(a['id'])
                    st.success("Agente eliminado.")
                    st.rerun()
    else:
        st.info("No se han creado agentes aún.")
        
    st.markdown("<br><hr style='border-top:1px solid rgba(255,255,255,0.08);'><br>", unsafe_allow_html=True)
    st.markdown("### ➕ Configurar Nuevo Agente Inteligente / Chatbot")
    
    with st.form("create_agent_form"):
        col_an, col_am = st.columns(2)
        with col_an:
            ag_name = st.text_input("Nombre del Agente", placeholder="Ej: Redactor SEO, Soporte Técnico")
        with col_am:
            ag_model = st.selectbox("Modelo LLM de Soporte", ["Gemini 1.5 Pro", "Claude 3.5 Sonnet", "GPT-4", "Llama 3 70B"])
            
        col_at, col_as = st.columns(2)
        with col_at:
            ag_temp = st.slider("Temperatura (Creatividad)", 0.0, 1.0, 0.7, 0.05)
        with col_as:
            ag_status = st.selectbox("Estado del Agente", ["Active", "Draft"])
            
        ag_prompt = st.text_area("System Prompt (Instrucciones del Agente)", 
                                  placeholder="Ej: Eres un asistente experto en finanzas...")
        
        st.markdown("#### 📂 Configuración del Sistema RAG (Búsqueda Vectorial)")
        uploaded_file = st.file_uploader("Sube la base de conocimiento (.txt, .pdf, .csv)", type=["pdf", "txt", "csv"])
        
        col_c1, col_c2 = st.columns(2)
        with col_c1:
            chunk_size = st.slider("Tamaño de Chunk (Tokens)", 128, 2048, 512, 128)
        with col_c2:
            chunk_overlap = st.slider("Solapamiento de Chunk (Tokens)", 0, 512, 64, 32)
            
        # Multi-agent option
        st.markdown("#### 🔗 Conexión de Agentes (Orquestador Multi-Agente)")
        multiagent_opt = st.checkbox("Encadenar este agente en un flujo multi-agente")
        if multiagent_opt:
            all_agents = [a["name"] for a in agents]
            if all_agents:
                st.selectbox("Enviar la salida formateada a:", all_agents)
            else:
                st.info("No hay otros agentes creados para encadenar.")
                
        submit_agent = st.form_submit_button("Crear y Compilar Agente")
        if submit_agent:
            if not ag_name or not ag_prompt:
                st.error("El nombre del agente y las instrucciones (prompt) son obligatorios.")
            else:
                # Mock RAG file logic
                rag_filename = uploaded_file.name if uploaded_file else ""
                if rag_filename:
                    st.toast(f"Vectorizando '{rag_filename}'... Generando indexación RAG con chunks de {chunk_size} tokens.")
                
                db.add_agent(ag_name, ag_model, ag_temp, ag_prompt, rag_filename, ag_status)
                st.success(f"Agente '{ag_name}' compilado y publicado con éxito.")
                st.rerun()
