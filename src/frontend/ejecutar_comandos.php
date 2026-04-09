<?php 'verificar_sesion.php';
// Se utiliza para mostrar errores en el codigo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Se configuran las cookies de la sesión para que no expire al cerrar el navegador
ini_set('session.cookie_lifetime', 0);

// Se inicia la sesión.
session_start();

// Incluir la configuración de base de datos y el logger
require_once '../database/db_config.php';

if (!isset($_SESSION['username'])) {
    $logger->warning('ACCESO_NO_AUTORIZADO', 'Intento de ejecutar comandos sin sesión iniciada');
    header('Location: login.php');
    exit();
}

// Establecer directorio de trabajo inicial si no existe
if (!isset($_SESSION['current_dir'])) {
    $_SESSION['current_dir'] = '/var/www/html/so/';
}

// Se incluye el archivo que contiene el array de comandos permitidos
require_once '../backend/array_commands.php';

// Se verifica si la solicitud es de tipo POST y si se ha enviado el parámetro 'comandos'
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["comando"])) {
    // Obtiene el comando ingresado
    $comandoUsuario = $_POST["comando"];

    // Se divide en dos partes la entrada, estas son: el comando base y los argumentos
    $partes = explode(" ", $comandoUsuario, 2);
    // Elimina los espacios en blanco
    $comandoBase = trim($partes[0]);
    // Obtiene los argumentos, solo si existen, y tambien elimina los espacios en blanco
    $argumentos = isset($partes[1]) ? trim($partes[1]) : '';

    // Registrar el comando ejecutado
    $logger->info('COMANDO', "Comando ejecutado: $comandoBase", $_SESSION['username'], [
        'comando_completo' => $comandoUsuario,
        'directorio' => $_SESSION['current_dir']
    ]);

    // Comprueba que el comando base exista en el array de comandos permitidos
    if (!array_key_exists($comandoBase, $comandos)) {
        $logger->warning('COMANDO_NO_PERMITIDO', "Intento de ejecutar comando no permitido: $comandoBase", $_SESSION['username']);
        echo "Comando no permitido";
        exit();
    }

    // Se llama a la función para ejecutar el comando e imprimir la salida
    $salida = ejecutarComando($comandoBase, $argumentos, $comandos);
    echo $salida;
} else {
    $logger->warning('SOLICITUD_INVALIDA', 'Solicitud de ejecución de comando inválida', $_SESSION['username']);
    echo "La solicitud no es valida";
}

// Se llama a la funcion ejecutarComando() para ejecutar el comando
function ejecutarComando($comandoBase, $argumentos, $comandos)
{
    global $logger;
    
    // Obtener el directorio actual de la sesión
    $directorioTrabajo = $_SESSION['current_dir'];

    // Manejo especial para el comando cd
    if ($comandoBase === 'cd') {
        // Si el argumento está vacío, ir al directorio home
        if (empty($argumentos)) {
            $_SESSION['current_dir'] = '/var/www/html/so/';
            $logger->debug('COMANDO_CD', "Cambiado al directorio home", $_SESSION['username']);
            return "Directorio cambiado a: " . $_SESSION['current_dir'];
        }

        // Sanitizar argumentos
        $argumentos = preg_replace('/[^a-zA-Z0-9\s\-_\.\/]/', '', $argumentos);

        // Manejar rutas absolutas y relativas
        if (strpos($argumentos, '/') === 0) {
            // Ruta absoluta
            $nuevaRuta = $argumentos;
        } else {
            // Ruta relativa
            $nuevaRuta = realpath($directorioTrabajo . '/' . $argumentos);
        }

        // Verificar si la ruta existe y es un directorio
        if (is_dir($nuevaRuta)) {
            $_SESSION['current_dir'] = rtrim($nuevaRuta, '/') . '/';
            $logger->debug('COMANDO_CD', "Directorio cambiado a: {$_SESSION['current_dir']}", $_SESSION['username']);
            return "Directorio cambiado a: " . $_SESSION['current_dir'];
        } else {
            $logger->warning('COMANDO_CD_ERROR', "Error al cambiar directorio: $argumentos - No encontrado", $_SESSION['username']);
            return "Error: Directorio no encontrado o inválido";
        }
    }

    // Reeconstruye el comando completo esto manejando el directorio de trabajo y sanitizando los argumentos según el comando
    switch ($comandoBase) {
        case 'mkdir':
        case 'rmdir':
        case 'touch':
            // Sanitiza el nombre del archivo/directorio antes de combinarlo con la ruta
            // Solo son permitidos caracteres alfanuméricos, espacios, guiones, guiones bajos y puntos
            $argumentos = preg_replace('/[^a-zA-Z0-9\s\-_\.]/', '', $argumentos);
            // Ya sanitizado se hace de nuevo el comando completo, añadiendo el directorio de trabajo
            $comandoCompleto = $comandoBase . " " . $directorioTrabajo . $argumentos;
            break;

        case 'cp':
        case 'mv':
            // Divide los argumentos en dos partes
            $partes = explode(" ", $argumentos, 2);
            if (count($partes) == 2) {
                // Sanitiza ambas partes antes de combinarlas.
                $partes[0] = preg_replace('/[^a-zA-Z0-9\s\-_\.\/]/', '', $partes[0]);
                $partes[1] = preg_replace('/[^a-zA-Z0-9\s\-_\.\/]/', '', $partes[1]);

                // Vuelve a contruir las rutas completas pero si la ruta es absoluta se usa tal cual y ya si no, se utiliza el directorio de trabajo
                $argumento1 = (strpos($partes[0], '/') === 0) ? $partes[0] : $directorioTrabajo . $partes[0];
                $argumento2 = (strpos($partes[1], '/') === 0) ? $partes[1] : $directorioTrabajo . $partes[1];
                // Ya se construye el comando completo
                $comandoCompleto = $comandoBase . " " . $argumento1 . " " . $argumento2;
            } else {
                // Si la sintaxis es incorrecta, se retorna un mensaje de error
                $logger->warning('COMANDO_SINTAXIS_INCORRECTA', "Sintaxis incorrecta para: $comandoBase", $_SESSION['username']);
                return "La sintaxis es incorrecta para: $comandoBase";
            }
            break;

        case 'ls':
            //Si el argumento esta vacio, se lista el directorio de trabajo.
            if (empty($argumentos)) {
                $comandoCompleto = "ls " . $directorioTrabajo;
            } else {
                $argumentos = preg_replace('/[^a-zA-Z0-9\s\-_\.\/]/', '', $argumentos);
                $comandoCompleto = (strpos($argumentos, '/') === 0) ? "ls " . $argumentos : "ls " . $directorioTrabajo . $argumentos;
            }
            break;

        case 'rm':
            $argumentos = preg_replace('/[^a-zA-Z0-9\s\-_\.\/]/', '', $argumentos);
            $comandoCompleto = (strpos($argumentos, '/') === 0) ? "rm " . $argumentos : "rm " . $directorioTrabajo . $argumentos;
            break;

        case 'cat':
        case 'less':
        case 'more':
            $argumentos = preg_replace('/[^a-zA-Z0-9\s\-_\.\/]/', '', $argumentos);
            $comandoCompleto = (strpos($argumentos, '/') === 0) ? "$comandoBase $argumentos" : "$comandoBase $directorioTrabajo$argumentos";
            break;

        case 'find':
            $argumentos = preg_replace('/[^a-zA-Z0-9\s\-_\.\/\*]/', '', $argumentos);
            $partes = explode(" ", $argumentos, 2);
            //Si el primer argumento es un punto, el comando se mantiene como find .
            if (count($partes) > 1 && trim($partes[0]) == '.') {
                $comandoCompleto = "find . " . $partes[1];
            } else {
                $comandoCompleto = (strpos($argumentos, '/') === 0) ? "find $argumentos" : "find $directorioTrabajo$argumentos";
            }
            break;

        case 'grep':
            $partes = explode(" ", $argumentos, 2);
            if (count($partes) == 2) {
                $expresionRegular = $partes[0];
                $argumentos = preg_replace('/[^a-zA-Z0-9\s\-_\.\/]/', '', $partes[1]);
                $comandoCompleto = (strpos($argumentos, '/') === 0) ? "grep '$expresionRegular' $argumentos" : "grep '$expresionRegular' $directorioTrabajo$argumentos";
            } else {
                $logger->warning('COMANDO_SINTAXIS_INCORRECTA', "Sintaxis incorrecta para: $comandoBase", $_SESSION['username']);
                return "Error: Sintaxis incorrecta para $comandoBase";
            }
            break;

        default:
            // Para todos los comandos que no manipulan archivos se ejecutan tal cual
            $comandoCompleto = $comandoBase . " " . $argumentos;
    }

    $logger->debug('COMANDO_EJECUTANDO', "Ejecutando: $comandoCompleto", $_SESSION['username']);

    try {
        // Se usa proc_open para ejecutar el comando de forma más segura
        $descriptorSpec = array(
            0 => array("pipe", "r"),  // stdin (entrada estándar)
            1 => array("pipe", "w"),  // stdout (salida estándar)
            2 => array("pipe", "w")   // stderr (error estándar)
        );

        // Ya se ejecuta el comando
        $proceso = proc_open($comandoCompleto, $descriptorSpec, $pipes, $directorioTrabajo);

        if (is_resource($proceso)) {
            // Se cierra el pipe de entrada
            fclose($pipes[0]);

            // Obtiene la salida del comando.
            $salida = stream_get_contents($pipes[1]);
            fclose($pipes[1]);

            // Obtiene los errores del comando
            $errores = stream_get_contents($pipes[2]);
            fclose($pipes[2]);

            // Con esto echo se cierra el proceso y se obtiene el código que retorna
            $valorRetorno = proc_close($proceso);

            // Si el código de retorno es diferente de 0, significa que hubo un error
            if ($valorRetorno !== 0) {
                $logger->error('COMANDO_ERROR', "Error al ejecutar ($comandoCompleto): $errores", $_SESSION['username']);
                return "Error al ejecutar ($comandoCompleto): <pre>" . htmlspecialchars($errores) . "</pre>";
            }

            $logger->debug('COMANDO_EXITOSO', "Comando ejecutado exitosamente: $comandoCompleto", $_SESSION['username']);
            // Muestra la salida del comando, usando htmlspecialchars() para mostrar los caracteres especiales de HTML de forma segura
            return "<pre>" . htmlspecialchars($salida) . "</pre>";
        } else {
            $logger->error('COMANDO_PROCESO_FALLIDO', "No se pudo iniciar el proceso para: $comandoCompleto", $_SESSION['username']);
            return "No se pudo iniciar el proceso";
        }
    } catch (Exception $e) {
        // Se obtiene cualquier excepción que suceda durante la ejecución
        $logger->error('COMANDO_EXCEPCION', "Excepción al ejecutar comando: " . $e->getMessage(), $_SESSION['username']);
        return "Error: " . htmlspecialchars($e->getMessage());
    }
}
?>