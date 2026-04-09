//Obtiene referencias a los elementos del DOM que se utillizaran
const terminal = document.getElementById('terminal');
const output = document.getElementById('output');
const commandInput = document.getElementById('commandInput');
const listaComandos = document.getElementById('lista-comandos');

// Función para registrar eventos del cliente
function registrarEvento(tipo, detalles = {}) {
    fetch('registrar_evento.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            tipo: tipo,
            detalles: detalles
        })
    }).catch(error => {
        console.error('Error al registrar evento:', error);
    });
}

// Registrar inicio de sesión terminal
registrarEvento('TERMINAL_CARGADA', {
    userAgent: navigator.userAgent,
    screenSize: `${window.innerWidth}x${window.innerHeight}`
});

// Función para agregar la salida a la terminal
function agregarSalida(text) {
    const salida = document.createElement('div');
    
    // Verifica si el texto contiene comandos o resultados y asigna las clases apropiadas
    if (text.startsWith('$> ')) {
        salida.classList.add('command-output'); // Comandos en verde
    } else {
        salida.classList.add('command-result'); // Resultados en blanco
    }

    salida.innerHTML = text + '<br>';
    output.appendChild(salida);
    output.scrollTop = output.scrollHeight;
}

// Evento para los elementos de la lista de comandos
if (listaComandos) {
    listaComandos.addEventListener('click', (event) => {
        if (event.target.tagName === 'LI') {
            const comando = event.target.dataset.command;
            commandInput.value = comando;
            commandInput.focus();

            // Registrar selección del comando
            registrarEvento('COMANDO_SELECCIONADO', {
                comando: comando
            });

            // Simula el evento Enter para ejecutar el comando automáticamente
            const enterEvent = new KeyboardEvent('keydown', {
                key: 'Enter',
                bubbles: true
            });
            commandInput.dispatchEvent(enterEvent);
        }
    });
}
    

// Evento para el input de la terminal
commandInput.addEventListener('keydown', (event) => {
    //Solo si se presiona enter
    if (event.key === 'Enter') {
        event.preventDefault();
        const comando = commandInput.value;
        agregarSalida('$> ' + comando);
        commandInput.value = '';

        // Registrar comando ejecutado
        registrarEvento('COMANDO_INGRESADO', {
            comando: comando
        });

        if (comando.trim().toLowerCase() === 'clear') {
            limpiarTerminal();
            return;
        }

        // Envia la solicitud AJAX
        const formData = new FormData();
formData.append('comando', comando);

fetch('ejecutar_comandos.php', {
    method: 'POST',
    body: formData
})
.then(response => response.text())
.then(data => {
    agregarSalida(data);

    registrarEvento('COMANDO_RESPUESTA', {
        comando: comando,
        exito: !data.includes('Error')
    });
})
.catch(error => {
    agregarSalida('Error: ' + error);

    registrarEvento('COMANDO_ERROR', {
        comando: comando,
        error: error.toString()
    });
});
    }
});

function limpiarTerminal() {
    output.innerHTML = '';
    registrarEvento('TERMINAL_LIMPIADA');
}

// Funcion para sugerir comandos
commandInput.addEventListener('input', function() {
    const entradaActual = commandInput.value.trim();

    // Limpiar si está vacío
    if (entradaActual === '') {
        limpiarSugerencias();
        return;
    }

    // Si no existe la lista, no hacer sugerencias
    if (!listaComandos) {
        limpiarSugerencias();
        return;
    }

    // Obtener sugerencias solo si existe listaComandos
    const sugerencias = Array.from(listaComandos.children)
        .filter(li => li.dataset.command.startsWith(entradaActual))
        .map(li => li.dataset.command);

    mostrarSugerencias(sugerencias);
});

//Muestra las sugerencias
function mostrarSugerencias(sugerencias) {
    limpiarSugerencias();

    if (sugerencias.length === 0) {
        return;
    }

    const divSugerencias = document.createElement('div');
    divSugerencias.id = 'sugerencias';
    divSugerencias.classList.add('sugerencia');

    sugerencias.forEach(sugerencia => {
        const sugerenciaDiv = document.createElement('div');
        sugerenciaDiv.textContent = sugerencia;
        sugerenciaDiv.classList.add('sugerenciaDiv');
        sugerenciaDiv.addEventListener('click', function() {
            commandInput.value = sugerencia + ' ';
            commandInput.focus();
            limpiarSugerencias();
            
            // Registrar selección de sugerencia
            registrarEvento('SUGERENCIA_SELECCIONADA', {
                sugerencia: sugerencia
            });
        });
        divSugerencias.appendChild(sugerenciaDiv);
    });

    document.body.appendChild(divSugerencias); // Ahora está fuera de la terminal
}

function limpiarSugerencias() {
    const sugerenciasExis = document.getElementById('sugerencias');
    if (sugerenciasExis) {
        sugerenciasExis.remove();
    }
}

//Se ejecuta handleUnload cuando el usuario está apunto de salir
window.addEventListener('beforeunload', handleUnload);

function handleUnload(e) {
    //Si se recarga la pagina no se hara nada
    if (performance.navigation.type === performance.navigation.TYPE_RELOAD) {
        return;
    }

    //Si se cierra la pagina se cierra sesion
    fetch('login.php', {
        method: 'POST',
        keepalive: true //Se mantiene viva la peticion aunque se cierre la pagina
    });
    
    // Registrar cierre de terminal
    registrarEvento('TERMINAL_CERRADA', {
        tiempoActivo: (Date.now() - window.sessionStartTime) / 1000
    });
}

//Cuando se recarga la pagina se pone el focus en la terminal
window.onload = function() {
    commandInput.focus();
    // Guardar el tiempo de inicio de sesión
    window.sessionStartTime = Date.now();
};

// Registrar cambios de tamaño de ventana
window.addEventListener('resize', function() {
    registrarEvento('TERMINAL_REDIMENSIONADA', {
        nuevoTamano: `${window.innerWidth}x${window.innerHeight}`
    });
});