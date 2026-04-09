<?php
$comandos = [
    'ls' => [
'description' => 'Lista archivos y directorios',
'syntax' => 'ls [opciones] [ruta]',
'examples' => [
    'ls -l' => 'Muestra lista detallada',
    'ls -a' => 'Muestra archivos ocultos',
    'ls -lh' => 'Muestra tamaños legibles'
    ]
],
'cd' => [
    'description' => 'Cambiar directorio',
    'syntax' => 'cd [ruta]',
    'examples' => [
        'cd /' => 'Ir a directorio raíz',
        'cd ~' => 'Ir a directorio home',
        'cd ..' => 'Subir un nivel'
    ]
],
'mkdir' => [
    'description' => 'Crear directorio',
    'syntax' => 'mkdir [nombre_directorio]',
    'examples' => [
        'mkdir docs' => 'Crear directorio docs',
        'mkdir -p dir1/dir2' => 'Crear directorios anidados'
    ]
],
'chmod' => [
    'description' => 'Cambiar permisos de archivos',
    'syntax' => 'chmod [opciones] modo archivo',
    'examples' => [
        'chmod 755 archivo.txt' => 'Dar permisos de lectura, escritura y ejecución al propietario, y lectura y ejecución a otros',
        'chmod +x script.sh' => 'Hacer ejecutable un archivo'
    ]
],
'ps' => [
    'description' => 'Mostrar procesos en ejecución',
    'syntax' => 'ps [opciones]',
    'examples' => [
        'ps aux' => 'Mostrar todos los procesos del sistema',
        'ps -ef' => 'Formato completo de lista de procesos'
    ]
],
'top' => [
    'description' => 'Monitor de procesos en tiempo real',
    'syntax' => 'top [opciones]',
    'examples' => [
        'top' => 'Mostrar procesos en tiempo real',
        'top -u usuario' => 'Mostrar procesos de un usuario específico'
    ]
],
'grep' => [
    'description' => 'Buscar patrones en archivos',
    'syntax' => 'grep [opciones] patrón [archivo]',
    'examples' => [
        'grep "texto" archivo.txt' => 'Buscar "texto" en archivo',
        'grep -r "palabra" /' => 'Buscar recursivamente en todo el sistema'
    ]
],
'df' => [
    'description' => 'Mostrar espacio en disco',
    'syntax' => 'df [opciones]',
    'examples' => [
        'df -h' => 'Mostrar espacio en formato legible',
        'df -i' => 'Mostrar información de inodos'
    ]
],
'du' => [
    'description' => 'Mostrar uso de espacio en directorio',
    'syntax' => 'du [opciones] [ruta]',
    'examples' => [
        'du -sh *' => 'Mostrar tamaño de archivos/directorios',
        'du -h --max-depth=1' => 'Mostrar uso por subdirectorio'
    ]
],
'tar' => [

    'description' => 'Comprimir/descomprimir archivos',
    'syntax' => 'tar [opciones] [archivo]',
    'examples' => [
        'tar -czf archivo.tar.gz directorio/' => 'Comprimir directorio',
        'tar -xzf archivo.tar.gz' => 'Descomprimir archivo'
    ]
],
'find' => [
    'description' => 'Buscar archivos en el sistema',
    'syntax' => 'find [ruta] [expresión]',
    'examples' => [
        'find . -name "*.txt"' => 'Buscar archivos .txt',
        'find / -type d -name "docs"' => 'Buscar directorios llamados docs'
    ]
],
'kill' => [
    'description' => 'Terminar procesos',
    'syntax' => 'kill [señal] PID',
    'examples' => [
        'kill -9 1234' => 'Forzar terminación del proceso',
        'kill -l' => 'Listar todas las señales disponibles'
    ]
],
'pwd' => [
    'description' => 'Muestra el directorio de trabajo actual',
    'syntax' => 'pwd',
    'examples' => [
        'pwd' => 'Mostrar ruta del directorio actual'
    ]
],
'touch' => [
    'description' => 'Crear archivos vacíos',
    'syntax' => 'touch [archivo]',
    'examples' => [
        'touch archivo.txt' => 'Crear archivo vacío o actualizar timestamp'
    ]
],
'rm' => [
    'description' => 'Eliminar archivos o directorios',
    'syntax' => 'rm [opciones] [archivo]',
    'examples' => [
        'rm archivo.txt' => 'Eliminar un archivo',
        'rm -r directorio' => 'Eliminar directorio y su contenido'
    ]
],
'cat' => [
    'description' => 'Muestra contenido de archivos',
    'syntax' => 'cat [archivo]',
    'examples' => [
        'cat archivo.txt' => 'Mostrar contenido del archivo'
    ]
],
'lsblk' => [
    'description' => 'Lista los dispositivos de bloque',
    'syntax' => 'lsblk [opciones]',
    'examples' => [
        'lsblk' => 'Mostrar todos los dispositivos de bloque',
        'lsblk -f' => 'Mostrar información sobre el sistema de archivos'
    ]
],
'rmdir' => [
    'description' => 'Elimina un directorio vacío',
    'syntax' => 'rmdir [nombre_directorio]',
    'examples' =>[
        'rmdir viejo' => 'Elimina el directorio "viejo" si está vacío'
    ]
],
'cp' => [
    'description' => 'Copia archivos o directorios',
    'syntax' => 'cp [opciones] origen destino',
    'examples' =>[
        'cp archivo.txt backup/' => 'Copia el archivo a la carpeta backup',
        'cp -r carpeta1 carpeta2' => 'Copia la carpeta 1 dentro de carpeta2'
    ]
],
'help' => [
    'description' => 'Muestra ayuda sobre comandos',
    'syntax' => 'help [comando]',
    'examples' => [
        'help' => 'Listar todos los comandos',
        'help ls' => 'Mostrar ayuda sobre el comando ls'
    ]
],
'clear' => [
    'description' => 'Limpia la pantalla de la terminal',
    'syntax' => 'clear',
    'examples' => [
        'clear' => 'Limpiar la pantalla'
    ]
],
'mv' => [
    'description' => 'Mueve o renombra archivos o directorios',               
    'syntax' => 'mv origen destino',
    'examples' => [  
        'mv archivo.txt nuevo_nombre.txt' => 'Renombra el archivo',
        'mv carpeta /otra_ruta/' => 'Mueve la carpeta a otra ubicación'
        ]
],
'less' => [
    'description' => 'Visualiza archivos página por página.',
    'syntax' => 'less [archivo]',
    'examples' => [
        'less archivo.txt' => 'Mostrar contenido del archivo con desplazamiento'
    ]
],
'more' => [
    'description' => 'Similar a less, pero con menos funcionalidades.',
    'syntax' => 'more [archivo]',
    'examples' => [
        'more archivo.txt' => 'Mostrar el contenido del archivo, avanzando con Enter'
    ]
],
'nano' => [
'description' => 'Editor de texto simple en la terminal.',
'syntax' => 'nano [archivo]',
'examples' => [
    'nano archivo.txt' => 'Abrir archivo.txt en nano'
]
],
'vim' => [
'description' => 'Editor de texto avanzado en la terminal.',
'syntax' => 'vim [archivo]',
'examples' => [
    'vim archivo.txt' => 'Abrir archivo.txt en vim'
]
],
'echo' => [
'description' => 'Muestra texto o variables en la terminal.',
'syntax' => 'echo [texto]',
'examples' => [
    'echo "Hola Mundo"' => 'Imprimir "Hola Mundo" en la terminal'
]
],
'man' => [
'description' => 'Muestra el manual de un comando.',
'syntax' => 'man [comando]',
'examples' => [
    'man ls' => 'Mostrar el manual del comando ls'
]
],
'whoami' => [
'description' => 'Muestra el usuario actual.',
'syntax' => 'whoami',
'examples' => [
    'whoami' => 'Mostrar el nombre del usuario actual'
]
],
'id' => [
'description' => 'Muestra información del usuario y grupos.',
'syntax' => 'id [usuario]',
'examples' => [
    'id' => 'Mostrar información del usuario actual',
    'id usuario' => 'Mostrar información del usuario especificado'
]
],
'passwd' => [
'description' => 'Cambia la contraseña del usuario actual.',
'syntax' => 'passwd',
'examples' => [
    'passwd' => 'Solicita nueva contraseña para el usuario actual'
]
],
'sudo' => [
'description' => 'Ejecuta un comando como superusuario.',
'syntax' => 'sudo [comando]',
'examples' => [
    'sudo apt update' => 'Ejecutar actualización de paquetes como superusuario'
]
],
'apt update' => [
'description' => 'Actualiza la lista de paquetes disponibles.',
'syntax' => 'apt update',
'examples' => [
    'sudo apt update' => 'Actualizar la lista de paquetes'
]
],
'apt upgrade' => [
'description' => 'Actualiza los paquetes instalados.',
'syntax' => 'apt upgrade',
'examples' => [
    'sudo apt upgrade' => 'Actualizar todos los paquetes del sistema'
]
],
'apt install' => [
'description' => 'Instala un paquete.',
'syntax' => 'apt install [paquete]',
'examples' => [
    'sudo apt install htop' => 'Instalar el paquete htop'
]
],
'apt remove' => [
'description' => 'Elimina un paquete.',
'syntax' => 'apt remove [paquete]',
'examples' => [
    'sudo apt remove htop' => 'Eliminar el paquete htop'
]
],
'dpkg -i' => [
'description' => 'Instala un archivo .deb manualmente.',
'syntax' => 'dpkg -i [archivo.deb]',
'examples' => [
    'sudo dpkg -i paquete.deb' => 'Instalar un paquete .deb descargado manualmente'
]
],
'htop' =>[
'desdcription' => 'Similar a top, pero más visual (requiere instalación)',
'syntax' => 'htop',
'examples' => [
    'htop' => 'Mostrar procesos en un entorno visual interactivo',
    'sudo apt install htop' => 'Instalar htop en sistemas basados en Debian'
]
],
'killall' => [
    'description' => 'Termina procesos por su nombre',
    'syntax' => 'killall [opciones] nombre_proceso',
    'examples' =>[
        'killall firefox' => 'Finalizar todas las instgancias de Firefox',
        'killall -9 apache2' => 'Forzar la terminación de todos los procesos de Apache2'
    ]
],
    'free' => [
'description' => 'Muestra la memoria libre y usada.',
'syntax' => 'free [opciones]',
'examples' => [
    'free -h' => 'Mostrar memoria en formato legible',
    'free -m' => 'Mostrar memoria en megabytes'
]
],
'uname' => [
'description' => 'Muestra información del sistema.',
'syntax' => 'uname [opciones]',
'examples' => [
    'uname -a' => 'Mostrar toda la información del sistema',
    'uname -r' => 'Mostrar la versión del kernel'
]
],
'uptime' => [
'description' => 'Muestra cuánto tiempo ha estado encendido el sistema.',
'syntax' => 'uptime',
'examples' => [
    'uptime' => 'Mostrar tiempo activo del sistema y carga media'
]
],
'who' => [
'description' => 'Muestra los usuarios conectados.',
'syntax' => 'who',
'examples' => [
    'who' => 'Mostrar lista de usuarios conectados'
]
],
'w' => [
'description' => 'Muestra información detallada de usuarios conectados.',
'syntax' => 'w',
'examples' => [
    'w' => 'Mostrar qué hacen los usuarios conectados'
]
], 
'chown' => [
'description' => 'Cambia el propietario de un archivo o directorio.',
'syntax' => 'chown [opciones] nuevo_dueño[:nuevo_grupo] archivo',
'examples' => [
    'chown usuario archivo.txt' => 'Cambiar el propietario del archivo a "usuario"',
    'chown usuario:grupo directorio/' => 'Cambiar propietario y grupo de un directorio',
    'chown -R usuario:grupo carpeta/' => 'Cambiar propietario y grupo de una carpeta y su contenido'
]
],
'locate' => [
'description' => 'Busca archivos rápidamente (requiere actualizar la base de datos con updatedb).',
'syntax' => 'locate [nombre_archivo]',
'examples' => [
    'locate documento.pdf' => 'Buscar todas las ubicaciones de "documento.pdf"',
    'sudo updatedb' => 'Actualizar la base de datos de archivos para nuevas búsquedas'
]
],
'wget' => [
'description' => 'Descarga archivos desde la web.',
'syntax' => 'wget [opciones] URL',
'examples' => [
    'wget https://ejemplo.com/archivo.zip' => 'Descargar archivo desde una URL',
    'wget -c https://ejemplo.com/archivo.zip' => 'Reanudar una descarga interrumpida'
]
],
'curl' => [
'description' => 'Transfiere datos desde o hacia un servidor.',
'syntax' => 'curl [opciones] URL',
'examples' => [
    'curl https://ejemplo.com' => 'Obtener el contenido de una página web',
    'curl -O https://ejemplo.com/archivo.zip' => 'Descargar un archivo'
]
],
'zip' => [
'description' => 'Comprime archivos en formato .zip.',
'syntax' => 'zip [opciones] archivo.zip archivos_a_comprimir',
'examples' => [
    'zip archivos.zip archivo1.txt archivo2.txt' => 'Comprimir varios archivos en un zip',
    'zip -r carpeta.zip carpeta/' => 'Comprimir una carpeta completa'
]
],
'unzip' => [
'description' => 'Descomprime archivos .zip.',
'syntax' => 'unzip [opciones] archivo.zip',
'examples' => [
    'unzip archivo.zip' => 'Extraer el contenido de un archivo ZIP',
    'unzip -d carpeta archivo.zip' => 'Extraer el contenido en un directorio específico'
]
],
'shutdown' => [
'description' => 'Apaga o reinicia el sistema.',
'syntax' => 'shutdown [opciones] [tiempo]',
'examples' => [
    'shutdown now' => 'Apagar el sistema inmediatamente',
    'shutdown -r +10' => 'Reiniciar el sistema en 10 minutos'
]
],
'reboot' => [
'description' => 'Reinicia el sistema.',
'syntax' => 'reboot',
'examples' => [
    'reboot' => 'Reiniciar el sistema de inmediato'
]
],
];
?>
