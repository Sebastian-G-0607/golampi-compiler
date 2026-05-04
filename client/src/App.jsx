import { useState, useRef, useEffect, useCallback } from 'react';
import * as monaco from 'monaco-editor';
import './App.css';

// Configuración de workers para Monaco Editor en Vite
import editorWorker from 'monaco-editor/esm/vs/editor/editor.worker?worker';
import jsonWorker from 'monaco-editor/esm/vs/language/json/json.worker?worker';
import cssWorker from 'monaco-editor/esm/vs/language/css/css.worker?worker';
import htmlWorker from 'monaco-editor/esm/vs/language/html/html.worker?worker';
import tsWorker from 'monaco-editor/esm/vs/language/typescript/ts.worker?worker';

self.MonacoEnvironment = {
  getWorker(_, label) {
    if (label === 'json') {
      return new jsonWorker();
    }
    if (label === 'css' || label === 'scss' || label === 'less') {
      return new cssWorker();
    }
    if (label === 'html' || label === 'handlebars' || label === 'razor') {
      return new htmlWorker();
    }
    if (label === 'typescript' || label === 'javascript') {
      return new tsWorker();
    }
    return new editorWorker();
  },
};

function App() {
  const editorRef = useRef(null);
  const monacoInstance = useRef(null);
  const leftPanelRef = useRef(null);
  const [output, setOutput] = useState('');
  const [terminalHeight, setTerminalHeight] = useState(35);
  const [isResizing, setIsResizing] = useState(false);

  const startResizing = useCallback(() => {
    setIsResizing(true);
  }, []);

  const stopResizing = useCallback(() => {
    setIsResizing(false);
  }, []);

  const resize = useCallback(
    (mouseMoveEvent) => {
      if (isResizing && leftPanelRef.current) {
        const panelRect = leftPanelRef.current.getBoundingClientRect();
        const newHeight =
          ((panelRect.bottom - mouseMoveEvent.clientY) / panelRect.height) * 100;
        if (newHeight > 10 && newHeight < 85) {
          setTerminalHeight(newHeight);
        }
      }
    },
    [isResizing]
  );

  useEffect(() => {
    window.addEventListener('mousemove', resize);
    window.addEventListener('mouseup', stopResizing);
    return () => {
      window.removeEventListener('mousemove', resize);
      window.removeEventListener('mouseup', stopResizing);
    };
  }, [resize, stopResizing]);

  useEffect(() => {
    if (editorRef.current) {
      monaco.editor.defineTheme('custom-dark', {
        base: 'vs-dark',
        inherit: true,
        rules: [],
        colors: {
          'editor.background': '#1d1d20',
        },
      });

      monacoInstance.current = monaco.editor.create(editorRef.current, {
        value: '',
        language: 'shell',
        theme: 'custom-dark',
        automaticLayout: true,
        minimap: { enabled: false },
        fontSize: 14,
        fontFamily: "'JetBrains Mono', 'Fira Code', 'Consolas', monospace",
        fontWeight: 'bold',
        fontLigatures: true,
      });
    }

    return () => {
      monacoInstance.current?.dispose();
    };
  }, []);

  const handleLoadFile = (event) => {
    const file = event.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = (e) => {
        const content = e.target.result;
        monacoInstance.current?.setValue(content);
      };
      reader.readAsText(file);
    }
    // Reset input value to allow loading the same file again
    event.target.value = '';
  };

  const handleExecute = async () => {
    const code = monacoInstance.current?.getValue();
    if (!code) return;

    setOutput((prev) => prev + '\n>> Executing...\n');
    
    try {
      const response = await fetch('http://localhost:8080/api/parse', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ code }),
      });

      const data = await response.json();

      if (!response.ok || !data.success) {
        const errMsg = data?.error?.message ?? data?.message ?? `HTTP error ${response.status}`;
        setOutput((prev) => prev + `Error: ${errMsg}\n`);
        return;
      }

      const output = data.data?.output ?? '';
      setOutput((prev) => prev + output + '\n');

    } catch (error) {
      setOutput((prev) => prev + `Error: ${error.message}\n`);
    }
  };

  const handleClear = () => {
    setOutput('');
  };

  const handleClearEditor = () => {
    monacoInstance.current?.setValue('');
  };

  const handleSaveCode = () => {
    const code = monacoInstance.current?.getValue();
    if (!code) {
      alert('No hay código para guardar');
      return;
    }

    const blob = new Blob([code], { type: 'text/plain' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = 'programa.txt';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
  };

  const handleCopyConsole = async () => {
    if (!output) {
      alert('No hay contenido en la consola para copiar');
      return;
    }

    const cleanOutput = output.replace(/\n>> Executing\.\.\.\n/g, '').trimStart();

    try {
      await navigator.clipboard.writeText(cleanOutput);
    } catch (err) {
      alert('Error al copiar: ' + err.message);
    }
  };

  const handleSaveConsole = () => {
    if (!output) {
      alert('No hay contenido en la consola para guardar');
      return;
    }

    const blob = new Blob([output], { type: 'text/plain' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = 'console_output.txt';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
  };

  const handleViewErrors = async () => {
    try {
      const response = await fetch('http://localhost:8080/api/errors');
      const html = await response.text();
      
      const blob = new Blob([html], { type: 'text/html' });
      const url = URL.createObjectURL(blob);
      window.open(url, '_blank');
    } catch (error) {
      alert(`Error al obtener los errores: ${error.message}`);
    }
  };

  const handleViewSymbols = async () => {
    try {
      const response = await fetch('http://localhost:8080/api/symbols');
      const html = await response.text();
      
      const blob = new Blob([html], { type: 'text/html' });
      const url = URL.createObjectURL(blob);
      window.open(url, '_blank');
    } catch (error) {
      alert(`Error al obtener la tabla de símbolos: ${error.message}`);
    }
  };

  const colorizeOutput = (text) => {
    // Escapar HTML para evitar inyección
    const escaped = text
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;');
    
    // Aplicar colores con expresiones regulares
    return escaped
      // Errores (líneas que comienzan con "error" o "Error")
      .replace(/^([Ee]rror.*)$/gm, '<span style="color: #c49498;">$1</span>')
  };

  return (
    <div className="app-container">
      <div className="toolbar">
        <div className="toolbar-left">
          <input
            type="file"
            accept=".*"
            id="file-upload"
            style={{ display: 'none' }}
            onChange={handleLoadFile}
          />
          <label htmlFor="file-upload" className="btn">
            Load Script
          </label>
          <button className="btn execute-btn" onClick={handleExecute}>Execute</button>
          <button className="btn clear-editor-btn" onClick={handleClearEditor}>Clear Editor</button>
          <button className="btn clear-btn" onClick={handleClear}>Clear terminal</button>
          <button className="btn save-code-btn" onClick={handleSaveCode}>Save Code</button>
        </div>
        <div className="toolbar-title">
          <span className="app-title">Golampi</span>
          <span className="app-subtitle">Golampi Language Compiler</span>
        </div>
      </div>
      
      <div className="main-content">
        <div className="left-panel" ref={leftPanelRef}>
          <div className="editor-wrapper">
            <div className="editor-container" ref={editorRef}></div>
          </div>
          
          <div className="resizer" onMouseDown={startResizing}></div>

          <div className="terminal-wrapper" style={{ height: `${terminalHeight}%`, minHeight: '100px' }}>
            <div className="terminal-header">
              <div className="terminal-header-title">     Terminal Output</div>
              <button className="terminal-copy-btn" onClick={handleCopyConsole} title="Copy Console">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                  <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                  <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                </svg>
              </button>
            </div>
            <div className="terminal-content">
              <pre dangerouslySetInnerHTML={{ __html: colorizeOutput(output) }}></pre>
            </div>
          </div>
        </div>

        <div className="right-sidebar">
          {/* Save Console */}
          <div className="sidebar-icon" title="Save Console" onClick={handleSaveConsole}>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
              <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path>
              <polyline points="13 2 13 9 20 9"></polyline>
            </svg>
          </div>
          {/* View Errors */}
          <div className="sidebar-icon" title="View Errors" onClick={handleViewErrors}>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
              <circle cx="12" cy="12" r="10"></circle>
              <line x1="12" y1="8" x2="12" y2="12"></line>
              <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
          </div>
          {/* View Symbols Table */}
          <div className="sidebar-icon" title="View Symbols" onClick={handleViewSymbols}>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
              <rect x="3" y="3" width="7" height="7"></rect>
              <rect x="14" y="3" width="7" height="7"></rect>
              <rect x="14" y="14" width="7" height="7"></rect>
              <rect x="3" y="14" width="7" height="7"></rect>
            </svg>
          </div>
          {/* Tree Structure */}
          <div className="sidebar-icon" title="Tree Structure">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
              <line x1="12" y1="2" x2="12" y2="6"></line>
              <line x1="12" y1="6" x2="4" y2="10"></line>
              <line x1="12" y1="6" x2="20" y2="10"></line>
              <circle cx="4" cy="10" r="1"></circle>
              <circle cx="20" cy="10" r="1"></circle>
              <line x1="4" y1="10" x2="4" y2="14"></line>
              <line x1="20" y1="10" x2="20" y2="14"></line>
              <circle cx="4" cy="14" r="1"></circle>
              <circle cx="20" cy="14" r="1"></circle>
              <line x1="12" y1="6" x2="12" y2="18"></line>
              <circle cx="12" cy="2" r="1"></circle>
            </svg>
          </div>
          {/* Git Branch */}
          <div className="sidebar-icon" title="Source Control">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
              <line x1="6" y1="3" x2="6" y2="15"></line>
              <circle cx="18" cy="6" r="3"></circle>
              <circle cx="6" cy="18" r="3"></circle>
              <path d="M18 9a9 9 0 0 1-9 9"></path>
            </svg>
          </div>

          <div className="sidebar-spacer"></div>

          {/* Account */}
          <div className="sidebar-icon" title="Account">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
              <circle cx="12" cy="7" r="4"></circle>
            </svg>
          </div>
          {/* Settings */}
          <div className="sidebar-icon" title="Settings">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
              <circle cx="12" cy="12" r="3"></circle>
              <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
            </svg>
          </div>
        </div>
      </div>
    </div>
  );
}

export default App;
