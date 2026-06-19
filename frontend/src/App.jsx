import React, { useState } from 'react';
import { 
  Bot, 
  Cpu, 
  Database, 
  FileText, 
  ArrowRight, 
  Layers, 
  Code, 
  CheckCircle,
  Play, 
  Search, 
  Settings,
  Sparkles,
  Users,
  Compass
} from 'lucide-react';

function App() {
  const [ragStep, setRagStep] = useState(0);
  const [isSimulatingAgent, setIsSimulatingAgent] = useState(false);
  const [simulationProgress, setSimulationProgress] = useState(0);
  const [simulationOutputs, setSimulationOutputs] = useState({
    planner: '',
    researcher: '',
    writer: ''
  });

  // RAG Steps info
  const ragStepsInfo = [
    {
      title: "1. Ingesta de Documentos",
      desc: "Sube archivos PDF, CSV o TXT. El sistema lee el contenido en bruto preparándolo para el preprocesamiento.",
      icon: <FileText className="text-cyan-400" size={28} />,
      color: "#00F2FE",
      render: () => (
        <div style={{ display: 'flex', flexDirection: 'column', gap: '10px', alignItems: 'center', padding: '20px' }}>
          <div style={{ padding: '15px 25px', background: 'rgba(0, 242, 254, 0.1)', border: '1px dashed #00F2FE', borderRadius: '12px', textAlign: 'center', width: '80%' }}>
            <FileText size={40} style={{ color: '#00F2FE', marginBottom: '8px' }} />
            <div style={{ fontSize: '0.9rem', color: '#F8FAFC', fontWeight: 'bold' }}>manual_organizacion.pdf</div>
            <div style={{ fontSize: '0.75rem', color: '#94A3B8' }}>488.5 KB • 12 páginas</div>
          </div>
          <div style={{ fontSize: '0.8rem', color: '#94A3B8', textAlign: 'center' }}>
            Listo para fragmentar e indexar.
          </div>
        </div>
      )
    },
    {
      title: "2. Fragmentación (Chunking)",
      desc: "El documento se segmenta en trozos pequeños (chunks) de tamaño fijo (ej. 512 tokens) con un solapamiento del 10% para conservar el contexto semántico de los bordes.",
      icon: <Layers className="text-purple-400" size={28} />,
      color: "#A259FF",
      render: () => (
        <div style={{ display: 'flex', flexDirection: 'column', gap: '8px', padding: '10px' }}>
          <div style={{ padding: '10px', background: 'rgba(162, 89, 255, 0.15)', border: '1px solid rgba(162, 89, 255, 0.3)', borderRadius: '8px', fontSize: '0.8rem' }}>
            <strong style={{ color: '#A259FF' }}>Chunk #1:</strong> \"Nuestra empresa cuenta con una política de soporte al cliente activa las 24 horas del día. Toda solicitud de servicio...\"
          </div>
          <div style={{ padding: '10px', background: 'rgba(162, 89, 255, 0.15)', border: '1px solid rgba(162, 89, 255, 0.3)', borderRadius: '8px', fontSize: '0.8rem' }}>
            <strong style={{ color: '#A259FF' }}>Chunk #2:</strong> \"...toda solicitud de servicio debe responderse en un plazo máximo de 2 horas según los SLAs acordados en el contrato oficial...\"
          </div>
          <div style={{ fontSize: '0.75rem', color: '#94A3B8', textAlign: 'center', fontStyle: 'italic' }}>
            Obsérvese la coincidencia de texto sombreado (solapamiento semántico).
          </div>
        </div>
      )
    },
    {
      title: "3. Generación de Embeddings",
      desc: "Cada fragmento se envía a un modelo de embedding para transformarlo en un vector numérico (lista de decimales de alta dimensión) que captura su significado semántico.",
      icon: <Cpu className="text-pink-400" size={28} />,
      color: "#FF007F",
      render: () => (
        <div style={{ display: 'flex', flexDirection: 'column', gap: '15px', padding: '15px' }}>
          <div style={{ fontFamily: 'monospace', fontSize: '0.75rem', background: '#0F172A', padding: '12px', borderRadius: '8px', border: '1px solid rgba(255,255,255,0.05)', color: '#FF007F', overflowX: 'auto' }}>
            Embedding(Chunk #1) = [<br/>
            &nbsp;&nbsp;0.0142981, -0.0988219, 0.4491028, 0.1293810,<br/>
            &nbsp;&nbsp;-0.3429181, 0.7719283, 0.0583190, -0.1983722,<br/>
            &nbsp;&nbsp;... 1536 dimensiones totales ...<br/>
            ]
          </div>
          <div style={{ display: 'flex', justifyContent: 'center' }}>
            <div style={{ height: '3px', width: '50px', background: 'linear-gradient(90deg, #A259FF, #FF007F)', borderRadius: '2px' }}></div>
          </div>
        </div>
      )
    },
    {
      title: "4. Base de Datos Vectorial",
      desc: "Los vectores resultantes se almacenan en un índice espacial optimizado para búsquedas rápidas utilizando similitud de coseno.",
      icon: <Database className="text-emerald-400" size={28} />,
      color: "#10B981",
      render: () => (
        <div style={{ display: 'flex', flexDirection: 'column', alignItems: 'center', gap: '15px', padding: '10px' }}>
          <div style={{ position: 'relative', width: '150px', height: '120px', border: '1px solid rgba(255,255,255,0.1)', borderRadius: '8px', padding: '10px' }}>
            {/* Visual simulation of spatial 3D points */}
            <div style={{ position: 'absolute', top: '20px', left: '30px', width: '8px', height: '8px', background: '#10B981', borderRadius: '50%', boxShadow: '0 0 8px #10B981' }}></div>
            <div style={{ position: 'absolute', top: '70px', left: '110px', width: '8px', height: '8px', background: '#00F2FE', borderRadius: '50%', boxShadow: '0 0 8px #00F2FE' }}></div>
            <div style={{ position: 'absolute', top: '40px', left: '80px', width: '8px', height: '8px', background: '#FF007F', borderRadius: '50%', boxShadow: '0 0 8px #FF007F' }}></div>
            
            {/* Line connecting query and match */}
            <svg style={{ position: 'absolute', top: 0, left: 0, width: '100%', height: '100%' }}>
              <line x1="34" y1="24" x2="84" y2="44" stroke="rgba(255,255,255,0.2)" strokeDasharray="3,3" />
              <line x1="84" y1="44" x2="114" y2="74" stroke="rgba(0, 242, 254, 0.4)" strokeWidth="2" />
            </svg>
            <div style={{ position: 'absolute', bottom: '5px', left: '10px', fontSize: '0.65rem', color: '#64748B' }}>Índice K-Dimensional</div>
          </div>
          <div style={{ fontSize: '0.8rem', color: '#94A3B8' }}>Búsqueda de Vecinos Más Cercanos Activa.</div>
        </div>
      )
    },
    {
      title: "5. Recuperación y Síntesis",
      desc: "Cuando el usuario realiza una pregunta, se vectoriza la consulta, se recuperan los chunks más relevantes y se inyectan en el prompt para que el LLM genere la respuesta final.",
      icon: <Sparkles className="text-yellow-400" size={28} />,
      color: "#F59E0B",
      render: () => (
        <div style={{ display: 'flex', flexDirection: 'column', gap: '10px', padding: '10px' }}>
          <div style={{ padding: '8px', background: 'rgba(255,255,255,0.03)', borderRadius: '6px', fontSize: '0.75rem', borderLeft: '3px solid #00F2FE' }}>
            <span style={{ color: '#00F2FE', fontWeight: 'bold' }}>Prompt del Sistema:</span> \"Responde la pregunta basándote únicamente en el contexto provisto: [Contexto: Chunk #1, Chunk #2] ...\"
          </div>
          <div style={{ padding: '8px', background: 'rgba(16, 185, 129, 0.1)', borderRadius: '6px', fontSize: '0.75rem', borderLeft: '3px solid #10B981' }}>
            <span style={{ color: '#10B981', fontWeight: 'bold' }}>Respuesta AI:</span> \"Según el manual de la empresa (sección soporte), las solicitudes deben responderse en un máximo de 2 horas.\"
          </div>
        </div>
      )
    }
  ];

  // Run Multi-Agent simulation sequence
  const startAgentSimulation = () => {
    if (isSimulatingAgent) return;
    setIsSimulatingAgent(true);
    setSimulationProgress(1);
    setSimulationOutputs({ planner: 'Analizando requerimiento del usuario...', researcher: '', writer: '' });
    
    setTimeout(() => {
      setSimulationProgress(2);
      setSimulationOutputs(prev => ({
        ...prev,
        planner: '✅ Plan trazado: 1) Buscar métricas de ventas 2025 en base RAG, 2) Generar reporte estructurado.',
        researcher: 'Buscando en base RAG: reporte_ventas_2025.csv... Extrayendo datos clave del Q1...'
      }));
      
      setTimeout(() => {
        setSimulationProgress(3);
        setSimulationOutputs(prev => ({
          ...prev,
          researcher: '✅ Datos encontrados: Ventas Q1 = $1.2M (+15% YoY). Margen neto 18%. Principales productos: Licencias Cloud.',
          writer: 'Redactando borrador final con estilo profesional y corporativo...'
        }));
        
        setTimeout(() => {
          setSimulationProgress(4);
          setSimulationOutputs(prev => ({
            ...prev,
            writer: '🏆 Reporte Final de Ventas Q1:\n- Total: $1.2M (+15% YoY)\n- Rentabilidad: 18% margen neto\n- Impulsado principalmente por renovaciones de Licencias Cloud.'
          }));
          setIsSimulatingAgent(false);
        }, 1500);
      }, 1500);
    }, 1500);
  };

  return (
    <div>
      {/* HEADER NAVBAR */}
      <header style={{ borderBottom: '1px solid var(--color-border)', backdropFilter: 'blur(12px)', position: 'sticky', top: 0, zIndex: 100, backgroundColor: 'rgba(11, 15, 25, 0.8)' }}>
        <div className="container" style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', height: '70px' }}>
          <div style={{ display: 'flex', alignItems: 'center', gap: '10px' }}>
            <Bot className="text-cyan-400" size={32} style={{ filter: 'drop-shadow(0 0 8px rgba(0,242,254,0.4))' }} />
            <span style={{ fontSize: '1.4rem', fontWeight: 800, letterSpacing: '-0.02em' }}>
              <span className="gradient-text">Agentic RAG Lab</span>
            </span>
          </div>
          
          <nav style={{ display: 'flex', gap: '30px' }} className="hidden-mobile">
            <a href="#caracteristicas" style={{ color: 'var(--color-text-secondary)', textDecoration: 'none', fontSize: '0.95rem', fontWeight: 500, transition: 'color 0.2s' }} onMouseOver={e=>e.target.style.color='#00F2FE'} onMouseOut={e=>e.target.style.color='var(--color-text-secondary)'}>Características</a>
            <a href="#rag-flow" style={{ color: 'var(--color-text-secondary)', textDecoration: 'none', fontSize: '0.95rem', fontWeight: 500, transition: 'color 0.2s' }} onMouseOver={e=>e.target.style.color='#00F2FE'} onMouseOut={e=>e.target.style.color='var(--color-text-secondary)'}>Funcionamiento RAG</a>
            <a href="#multi-agente" style={{ color: 'var(--color-text-secondary)', textDecoration: 'none', fontSize: '0.95rem', fontWeight: 500, transition: 'color 0.2s' }} onMouseOver={e=>e.target.style.color='#00F2FE'} onMouseOut={e=>e.target.style.color='var(--color-text-secondary)'}>Multi-Agentes</a>
            <a href="#stack" style={{ color: 'var(--color-text-secondary)', textDecoration: 'none', fontSize: '0.95rem', fontWeight: 500, transition: 'color 0.2s' }} onMouseOver={e=>e.target.style.color='#00F2FE'} onMouseOut={e=>e.target.style.color='var(--color-text-secondary)'}>Tecnología</a>
          </nav>
          
          <div>
            <a href="http://localhost:8501" target="_blank" className="btn btn-primary" style={{ fontSize: '0.85rem', padding: '10px 20px' }}>
              Consola Admin (Dashboard) <ArrowRight size={16} />
            </a>
          </div>
        </div>
      </header>

      {/* HERO SECTION */}
      <section style={{ padding: '80px 0', position: 'relative', overflow: 'hidden' }}>
        <div className="container grid-2" style={{ alignItems: 'center' }}>
          <div>
            <div style={{ display: 'inline-flex', alignItems: 'center', gap: '8px', padding: '6px 16px', background: 'rgba(0, 242, 254, 0.07)', border: '1px solid rgba(0, 242, 254, 0.2)', borderRadius: '20px', fontSize: '0.85rem', color: 'var(--color-accent-blue)', marginBottom: '24px', fontWeight: 600 }}>
              <Sparkles size={14} /> Plataforma AI Agéntica con RAG Integrado
            </div>
            <h1 style={{ fontSize: '3.6rem', lineHeight: 1.1, fontWeight: 800, marginBottom: '20px', letterSpacing: '-0.03em' }}>
              Crea Agentes Inteligentes con <span className="gradient-text">Búsqueda RAG</span>
            </h1>
            <p style={{ color: 'var(--color-text-secondary)', fontSize: '1.2rem', marginBottom: '36px', lineHeight: 1.6 }}>
              Sube tus documentos técnicos, reglamentos u hojas de cálculo, y compila chatbots especializados. Encadena múltiples agentes en flujos coordinados con orquestación automática en segundos.
            </p>
            <div style={{ display: 'flex', gap: '16px', flexWrap: 'wrap' }}>
              <a href="http://localhost:8501" target="_blank" className="btn btn-primary">
                Lanzar Consola de Control
              </a>
              <a href="#rag-flow" className="btn btn-secondary">
                Ver Simulación RAG
              </a>
            </div>
          </div>

          <div style={{ position: 'relative' }}>
            <div className="glass-panel animate-pulse-glow" style={{ padding: '30px', border: '1px solid rgba(0, 242, 254, 0.25)', boxShadow: '0 0 40px rgba(0, 242, 254, 0.1)' }}>
              <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '20px' }}>
                <div style={{ display: 'flex', gap: '6px' }}>
                  <div style={{ width: '12px', height: '12px', borderRadius: '50%', background: '#EF4444' }}></div>
                  <div style={{ width: '12px', height: '12px', borderRadius: '50%', background: '#F59E0B' }}></div>
                  <div style={{ width: '12px', height: '12px', borderRadius: '50%', background: '#10B981' }}></div>
                </div>
                <div style={{ fontSize: '0.8rem', color: 'var(--color-text-secondary)' }}>preview_config_agente.json</div>
              </div>
              
              <div style={{ fontFamily: 'monospace', fontSize: '0.85rem', color: '#E2E8F0', display: 'flex', flexDirection: 'column', gap: '10px' }}>
                <div><span style={{ color: '#A259FF' }}>const</span> <span style={{ color: '#00F2FE' }}>agenteSoporte</span> = {"{"}</div>
                <div style={{ paddingLeft: '20px' }}><span style={{ color: '#FF007F' }}>nombre</span>: <span style={{ color: '#F59E0B' }}>"Soporte Clientes RAG"</span>,</div>
                <div style={{ paddingLeft: '20px' }}><span style={{ color: '#FF007F' }}>modelo</span>: <span style={{ color: '#F59E0B' }}>"Gemini 1.5 Pro"</span>,</div>
                <div style={{ paddingLeft: '20px' }}><span style={{ color: '#FF007F' }}>temperatura</span>: <span style={{ color: '#10B981' }}>0.3</span>,</div>
                <div style={{ paddingLeft: '20px' }}><span style={{ color: '#FF007F' }}>baseConocimiento</span>: <span style={{ color: '#F59E0B' }}>"manual_usuario.pdf"</span>,</div>
                <div style={{ paddingLeft: '20px' }}><span style={{ color: '#FF007F' }}>ragConfig</span>: {"{"}</div>
                <div style={{ paddingLeft: '40px' }}><span style={{ color: '#FF007F' }}>chunkSize</span>: <span style={{ color: '#10B981' }}>512</span>,</div>
                <div style={{ paddingLeft: '40px' }}><span style={{ color: '#FF007F' }}>overlap</span>: <span style={{ color: '#10B981' }}>64</span></div>
                <div style={{ paddingLeft: '20px' }}>{"}"},</div>
                <div style={{ paddingLeft: '20px' }}><span style={{ color: '#FF007F' }}>sistemaPrompt</span>: <span style={{ color: '#F59E0B' }}>"Responde dudas usando el pdf..."</span></div>
                <div>{"};"}</div>
              </div>
              
              <div style={{ marginTop: '20px', display: 'flex', justifyContent: 'space-between', alignItems: 'center', background: 'rgba(255,255,255,0.03)', padding: '10px 15px', borderRadius: '8px' }}>
                <span style={{ fontSize: '0.8rem', color: '#10B981' }}>● Listo para Desplegar</span>
                <Settings size={18} className="text-slate-400 animate-spin" style={{ animationDuration: '4s' }} />
              </div>
            </div>
            
            {/* Background glowing decorations */}
            <div style={{ position: 'absolute', top: '-10%', right: '-10%', width: '150px', height: '150px', borderRadius: '50%', filter: 'blur(80px)', background: '#00F2FE', opacity: 0.3, zIndex: -1 }}></div>
          </div>
        </div>
      </section>

      {/* CARACTERISTICAS SECTION */}
      <section id="caracteristicas" style={{ padding: '80px 0', borderTop: '1px solid var(--color-border)', background: 'rgba(255,255,255,0.01)' }}>
        <div className="container">
          <div style={{ textAlign: 'center', marginBottom: '60px' }}>
            <h2 style={{ fontSize: '2.5rem', marginBottom: '15px' }}>¿Qué ofrece nuestra plataforma?</h2>
            <p style={{ color: 'var(--color-text-secondary)', maxWidth: '600px', margin: '0 auto' }}>
              Diseñada para desarrolladores y administradores de sistemas que necesitan prototipar y desplegar agentes conversacionales inteligentes.
            </p>
          </div>
          
          <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(300px, 1fr))', gap: '30px' }}>
            <div className="glass-panel">
              <Database size={32} className="text-cyan-400" style={{ marginBottom: '20px' }} />
              <h3 style={{ fontSize: '1.25rem', marginBottom: '10px' }}>Pipeline RAG de Cero a Uno</h3>
              <p style={{ color: 'var(--color-text-secondary)', fontSize: '0.95rem' }}>
                Carga documentos directamente desde la consola, deja que el sistema fragmente el texto, cree embeddings y los aloje en el índice vectorial de forma automática.
              </p>
            </div>
            
            <div className="glass-panel">
              <Layers size={32} className="text-purple-400" style={{ marginBottom: '20px' }} />
              <h3 style={{ fontSize: '1.25rem', marginBottom: '10px' }}>Orquestación Multi-Agente</h3>
              <p style={{ color: 'var(--color-text-secondary)', fontSize: '0.95rem' }}>
                Configura múltiples agentes expertos y encadénalos. Por ejemplo, define que la salida formateada de un agente recopilador de datos sea la entrada de un agente analítico.
              </p>
            </div>
            
            <div className="glass-panel">
              <Users size={32} className="text-pink-400" style={{ marginBottom: '20px' }} />
              <h3 style={{ fontSize: '1.25rem', marginBottom: '10px' }}>Consola de Gestión CRUD</h3>
              <p style={{ color: 'var(--color-text-secondary)', fontSize: '0.95rem' }}>
                Administra los usuarios con diferentes niveles de acceso (Admin, Developer, Viewer) y supervisa los recursos de IA creados desde un panel interactivo centralizado.
              </p>
            </div>
          </div>
        </div>
      </section>

      {/* RAG SIMULATOR SECTION */}
      <section id="rag-flow" style={{ padding: '80px 0', borderTop: '1px solid var(--color-border)' }}>
        <div className="container">
          <div style={{ textAlign: 'center', marginBottom: '50px' }}>
            <h2 style={{ fontSize: '2.5rem', marginBottom: '15px' }}>Simulador del Proceso RAG</h2>
            <p style={{ color: 'var(--color-text-secondary)' }}>Haz clic en cada paso del diagrama para visualizar cómo se comporta la información en tiempo real.</p>
          </div>
          
          {/* Navigation Steps */}
          <div style={{ display: 'flex', gap: '10px', justifyContent: 'center', flexWrap: 'wrap', marginBottom: '40px' }}>
            {ragStepsInfo.map((step, idx) => (
              <button 
                key={idx}
                onClick={() => setRagStep(idx)}
                style={{
                  background: ragStep === idx ? 'linear-gradient(90deg, var(--color-accent-blue) 0%, #4FACFE 100%)' : 'rgba(255,255,255,0.03)',
                  color: ragStep === idx ? '#0B0F19' : 'var(--color-text-primary)',
                  border: '1px solid ' + (ragStep === idx ? 'var(--color-accent-blue)' : 'var(--color-border)'),
                  padding: '10px 20px',
                  borderRadius: '12px',
                  cursor: 'pointer',
                  fontWeight: 600,
                  transition: 'all 0.3s ease',
                  boxShadow: ragStep === idx ? '0 4px 15px rgba(0, 242, 254, 0.2)' : 'none'
                }}
              >
                Paso {idx + 1}
              </button>
            ))}
          </div>

          {/* Interactive display box */}
          <div className="glass-panel grid-2" style={{ alignItems: 'center', minHeight: '350px' }}>
            <div>
              <div style={{ display: 'flex', alignItems: 'center', gap: '12px', marginBottom: '15px' }}>
                {ragStepsInfo[ragStep].icon}
                <h3 style={{ fontSize: '1.6rem', color: ragStepsInfo[ragStep].color }}>{ragStepsInfo[ragStep].title}</h3>
              </div>
              <p style={{ color: 'var(--color-text-secondary)', fontSize: '1.05rem', lineHeight: 1.6 }}>
                {ragStepsInfo[ragStep].desc}
              </p>
            </div>
            
            <div style={{ background: 'rgba(15, 23, 42, 0.4)', border: '1px solid rgba(255, 255, 255, 0.05)', borderRadius: '12px', padding: '20px', minHeight: '220px', display: 'flex', justifyContent: 'center', alignItems: 'center', flexDirection: 'column' }}>
              {ragStepsInfo[ragStep].render()}
            </div>
          </div>
        </div>
      </section>

      {/* MULTI-AGENT SHOWCASE */}
      <section id="multi-agente" style={{ padding: '80px 0', borderTop: '1px solid var(--color-border)', background: 'rgba(255,255,255,0.01)' }}>
        <div className="container">
          <div style={{ textAlign: 'center', marginBottom: '50px' }}>
            <h2 style={{ fontSize: '2.5rem', marginBottom: '15px' }}>Orquestación Multi-Agente</h2>
            <p style={{ color: 'var(--color-text-secondary)', maxWidth: '600px', margin: '0 auto' }}>
              Los problemas complejos se solucionan dividiendo el trabajo. Observa cómo tres agentes especializados colaboran para responder una pregunta corporativa compleja.
            </p>
          </div>

          <div style={{ display: 'flex', justifyContent: 'center', marginBottom: '30px' }}>
            <button 
              className="btn btn-primary" 
              onClick={startAgentSimulation} 
              disabled={isSimulatingAgent}
              style={{ padding: '14px 32px' }}
            >
              <Play size={16} /> {isSimulatingAgent ? 'Simulando Proceso...' : 'Iniciar Simulación de Flujo'}
            </button>
          </div>

          {/* Workflow Graph Representation */}
          <div style={{ display: 'flex', flexDirection: 'column', gap: '30px', maxWidth: '800px', margin: '0 auto' }}>
            
            {/* Agent 1: Planner */}
            <div className="glass-panel" style={{ 
              opacity: simulationProgress >= 1 ? 1 : 0.4, 
              borderColor: simulationProgress === 1 ? 'var(--color-accent-blue)' : 'var(--color-border)',
              boxShadow: simulationProgress === 1 ? '0 0 15px rgba(0, 242, 254, 0.2)' : 'none'
            }}>
              <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '10px' }}>
                <div style={{ display: 'flex', gap: '10px', alignItems: 'center' }}>
                  <Compass className="text-cyan-400" size={24} />
                  <span style={{ fontWeight: 'bold', fontSize: '1.1rem' }}>Agente 1: Orquestador (Planner)</span>
                </div>
                <span style={{ fontSize: '0.75rem', color: '#64748B' }}>Modelo: GPT-4</span>
              </div>
              <p style={{ color: 'var(--color-text-secondary)', fontSize: '0.9rem', fontStyle: 'italic', background: 'rgba(0,0,0,0.15)', padding: '10px', borderRadius: '6px' }}>
                {simulationOutputs.planner || 'Esperando inicio...'}
              </p>
            </div>

            {/* Connecting Arrow */}
            {simulationProgress >= 2 && (
              <div style={{ display: 'flex', justifyContent: 'center', margin: '-15px 0' }}>
                <ArrowRight size={24} style={{ transform: 'rotate(90deg)', color: 'var(--color-accent-blue)' }} className="animate-bounce" />
              </div>
            )}

            {/* Agent 2: Researcher (RAG) */}
            <div className="glass-panel" style={{ 
              opacity: simulationProgress >= 2 ? 1 : 0.4, 
              borderColor: simulationProgress === 2 ? 'var(--color-accent-purple)' : 'var(--color-border)',
              boxShadow: simulationProgress === 2 ? '0 0 15px rgba(162, 89, 255, 0.2)' : 'none'
            }}>
              <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '10px' }}>
                <div style={{ display: 'flex', gap: '10px', alignItems: 'center' }}>
                  <Search className="text-purple-400" size={24} />
                  <span style={{ fontWeight: 'bold', fontSize: '1.1rem' }}>Agente 2: Buscador (RAG Researcher)</span>
                </div>
                <span style={{ fontSize: '0.75rem', color: '#64748B' }}>Modelo: Gemini 1.5 Pro</span>
              </div>
              <p style={{ color: 'var(--color-text-secondary)', fontSize: '0.9rem', fontStyle: 'italic', background: 'rgba(0,0,0,0.15)', padding: '10px', borderRadius: '6px' }}>
                {simulationOutputs.researcher || 'A la espera del plan del orquestador...'}
              </p>
            </div>

            {/* Connecting Arrow */}
            {simulationProgress >= 3 && (
              <div style={{ display: 'flex', justifyContent: 'center', margin: '-15px 0' }}>
                <ArrowRight size={24} style={{ transform: 'rotate(90deg)', color: 'var(--color-accent-purple)' }} className="animate-bounce" />
              </div>
            )}

            {/* Agent 3: Writer */}
            <div className="glass-panel" style={{ 
              opacity: simulationProgress >= 3 ? 1 : 0.4, 
              borderColor: simulationProgress >= 3 ? 'var(--color-accent-pink)' : 'var(--color-border)',
              boxShadow: simulationProgress === 3 ? '0 0 15px rgba(255, 0, 127, 0.2)' : 'none'
            }}>
              <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '10px' }}>
                <div style={{ display: 'flex', gap: '10px', alignItems: 'center' }}>
                  <Bot className="text-pink-400" size={24} />
                  <span style={{ fontWeight: 'bold', fontSize: '1.1rem' }}>Agente 3: Redactor (Writer Agent)</span>
                </div>
                <span style={{ fontSize: '0.75rem', color: '#64748B' }}>Modelo: Claude 3.5 Sonnet</span>
              </div>
              <p style={{ color: 'var(--color-text-secondary)', fontSize: '0.9rem', fontStyle: 'italic', background: 'rgba(0,0,0,0.15)', padding: '10px', borderRadius: '6px', whiteSpace: 'pre-line' }}>
                {simulationOutputs.writer || 'A la espera del reporte técnico...'}
              </p>
            </div>

          </div>
        </div>
      </section>

      {/* TECH STACK SECTION */}
      <section id="stack" style={{ padding: '80px 0', borderTop: '1px solid var(--color-border)' }}>
        <div className="container">
          <div style={{ textAlign: 'center', marginBottom: '50px' }}>
            <h2 style={{ fontSize: '2.5rem', marginBottom: '15px' }}>Tecnologías Utilizadas</h2>
            <p style={{ color: 'var(--color-text-secondary)' }}>La arquitectura premium combina herramientas ágiles tanto en el Frontend como en el Backend.</p>
          </div>
          
          <div style={{ display: 'grid', gridTemplateColumns: 'repeat(4, 1fr)', gap: '20px', textAlign: 'center' }}>
            <div className="glass-panel" style={{ padding: '20px' }}>
              <Code size={24} className="text-cyan-400" style={{ marginBottom: '8px' }} />
              <div style={{ fontSize: '1.1rem', fontWeight: 'bold' }}>React JS</div>
              <div style={{ fontSize: '0.8rem', color: 'var(--color-text-secondary)' }}>Interfaz de usuario interactiva</div>
            </div>
            
            <div className="glass-panel" style={{ padding: '20px' }}>
              <Cpu size={24} className="text-purple-400" style={{ marginBottom: '8px' }} />
              <div style={{ fontSize: '1.1rem', fontWeight: 'bold' }}>Python (Streamlit)</div>
              <div style={{ fontSize: '0.8rem', color: 'var(--color-text-secondary)' }}>Servidor backend y dashboard</div>
            </div>
            
            <div className="glass-panel" style={{ padding: '20px' }}>
              <Database size={24} className="text-emerald-400" style={{ marginBottom: '8px' }} />
              <div style={{ fontSize: '1.1rem', fontWeight: 'bold' }}>SQLite3</div>
              <div style={{ fontSize: '0.8rem', color: 'var(--color-text-secondary)' }}>Persistencia local de datos</div>
            </div>
            
            <div className="glass-panel" style={{ padding: '20px' }}>
              <Sparkles size={24} className="text-yellow-400" style={{ marginBottom: '8px' }} />
              <div style={{ fontSize: '1.1rem', fontWeight: 'bold' }}>Gemini API</div>
              <div style={{ fontSize: '0.8rem', color: 'var(--color-text-secondary)' }}>Modelos de lenguaje generativo</div>
            </div>
          </div>
        </div>
      </section>

      {/* FOOTER */}
      <footer style={{ borderTop: '1px solid var(--color-border)', padding: '40px 0', backgroundColor: '#090C14', color: 'var(--color-text-secondary)' }}>
        <div className="container" style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', flexWrap: 'wrap', gap: '20px' }}>
          <div>
            <div style={{ display: 'flex', alignItems: 'center', gap: '8px', marginBottom: '10px' }}>
              <Bot className="text-cyan-400" size={24} />
              <span style={{ fontWeight: 'bold', color: 'var(--color-text-primary)' }}>Agentic RAG Lab</span>
            </div>
            <div style={{ fontSize: '0.85rem' }}>© 2026 Agentic RAG Lab. Todos los derechos reservados.</div>
          </div>
          
          <div style={{ display: 'flex', gap: '24px', fontSize: '0.9rem' }}>
            <span style={{ display: 'flex', alignItems: 'center', gap: '6px' }}><CheckCircle size={14} className="text-emerald-400" /> Frontend compilado con Vite</span>
            <span style={{ display: 'flex', alignItems: 'center', gap: '6px' }}><CheckCircle size={14} className="text-emerald-400" /> Backend impulsado por Streamlit</span>
          </div>
        </div>
      </footer>
    </div>
  );
}

export default App;
