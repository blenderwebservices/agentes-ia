import sqlite3
import os

DB_PATH = os.path.join(os.path.dirname(os.path.abspath(__file__)), "..", "database.db")

def get_connection():
    conn = sqlite3.connect(DB_PATH)
    conn.row_factory = sqlite3.Row
    return conn

def init_db():
    conn = get_connection()
    cursor = conn.cursor()
    
    # Create Users table
    cursor.execute("""
    CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        role TEXT NOT NULL,
        status TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )
    """)
    
    # Create Agents table
    cursor.execute("""
    CREATE TABLE IF NOT EXISTS agents (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        model TEXT NOT NULL,
        temperature REAL DEFAULT 0.7,
        system_prompt TEXT NOT NULL,
        rag_source TEXT DEFAULT '',
        status TEXT DEFAULT 'Active',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )
    """)
    
    conn.commit()
    
    # Seed data if empty
    cursor.execute("SELECT COUNT(*) as count FROM users")
    if cursor.fetchone()["count"] == 0:
        cursor.executemany("""
        INSERT INTO users (name, email, role, status) VALUES (?, ?, ?, ?)
        """, [
            ("Alejandro Gomez", "alejandro@agentai.com", "Admin", "Active"),
            ("Sofía Rodriguez", "sofia@agentai.com", "Developer", "Active"),
            ("Mateo Fernández", "mateo@agentai.com", "Viewer", "Active"),
            ("Valeria Ruiz", "valeria@agentai.com", "Developer", "Inactive")
        ])
        conn.commit()
        
    cursor.execute("SELECT COUNT(*) as count FROM agents")
    if cursor.fetchone()["count"] == 0:
        cursor.executemany("""
        INSERT INTO agents (name, model, temperature, system_prompt, rag_source, status) VALUES (?, ?, ?, ?, ?, ?)
        """, [
            ("Soporte Clientes RAG", "Gemini 1.5 Pro", 0.3, "Eres un agente de soporte técnico experto. Utiliza la base de conocimiento para responder preguntas.", "manual_usuario.pdf", "Active"),
            ("Analista de Ventas", "GPT-4", 0.5, "Analizas reportes de ventas y provees insights estratégicos.", "reporte_ventas_2025.csv", "Active"),
            ("Redactor Creativo", "Claude 3.5 Sonnet", 0.9, "Escribes copys de marketing atractivos y creativos basados en la guía de marca.", "", "Active")
        ])
        conn.commit()
        
    conn.close()

# Users CRUD
def get_users():
    conn = get_connection()
    cursor = conn.cursor()
    cursor.execute("SELECT * FROM users ORDER BY created_at DESC")
    rows = [dict(row) for row in cursor.fetchall()]
    conn.close()
    return rows

def add_user(name, email, role, status):
    conn = get_connection()
    cursor = conn.cursor()
    try:
        cursor.execute("INSERT INTO users (name, email, role, status) VALUES (?, ?, ?, ?)", (name, email, role, status))
        conn.commit()
        success = True
    except sqlite3.IntegrityError:
        success = False
    conn.close()
    return success

def update_user(user_id, name, email, role, status):
    conn = get_connection()
    cursor = conn.cursor()
    try:
        cursor.execute("UPDATE users SET name=?, email=?, role=?, status=? WHERE id=?", (name, email, role, status, user_id))
        conn.commit()
        success = True
    except sqlite3.IntegrityError:
        success = False
    conn.close()
    return success

def delete_user(user_id):
    conn = get_connection()
    cursor = conn.cursor()
    cursor.execute("DELETE FROM users WHERE id=?", (user_id,))
    conn.commit()
    conn.close()

# Agents CRUD
def get_agents():
    conn = get_connection()
    cursor = conn.cursor()
    cursor.execute("SELECT * FROM agents ORDER BY created_at DESC")
    rows = [dict(row) for row in cursor.fetchall()]
    conn.close()
    return rows

def add_agent(name, model, temperature, system_prompt, rag_source, status):
    conn = get_connection()
    cursor = conn.cursor()
    cursor.execute("INSERT INTO agents (name, model, temperature, system_prompt, rag_source, status) VALUES (?, ?, ?, ?, ?, ?)", 
                   (name, model, temperature, system_prompt, rag_source, status))
    conn.commit()
    conn.close()

def update_agent(agent_id, name, model, temperature, system_prompt, rag_source, status):
    conn = get_connection()
    cursor = conn.cursor()
    cursor.execute("UPDATE agents SET name=?, model=?, temperature=?, system_prompt=?, rag_source=?, status=? WHERE id=?",
                   (name, model, temperature, system_prompt, rag_source, agent_id))
    conn.commit()
    conn.close()

def delete_agent(agent_id):
    conn = get_connection()
    cursor = conn.cursor()
    cursor.execute("DELETE FROM agents WHERE id=?", (agent_id,))
    conn.commit()
    conn.close()

if __name__ == "__main__":
    init_db()
    print("Database initialized successfully.")
