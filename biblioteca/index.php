<?php
// index.php - Archivo principal (Enrutador)
session_start();

/**
 * 1. Carga de Configuración y Conexión
 * El archivo conexion.php debe definir la variable $pdo
 */
require_once "config/conexion.php";

/**
 * 2. Importación de Controladores
 */
require_once "controllers/LoginController.php";
require_once "controllers/LibroController.php";
require_once "controllers/SocioController.php";
require_once "controllers/EmpleadoController.php";
require_once "controllers/PrestamoController.php";

/**
 * 3. Captura de la acción y el ID de la URL
 * Usamos el operador de fusión de nulidad (??) para limpieza
 */
$action = $_GET['action'] ?? 'login';
$id     = $_GET['id'] ?? null;

/**
 * 4. Instancia de los controladores
 * Pasamos la instancia de $pdo (creada en conexion.php) a cada controlador
 */
try {
    $loginCtrl    = new LoginController($pdo);
    $libroCtrl    = new LibroController($pdo);
    $socioCtrl    = new SocioController($pdo);
    $empleadoCtrl = new EmpleadoController($pdo);
    $prestamoCtrl = new PrestamoController($pdo);
} catch (Exception $e) {
    die("Error al instanciar controladores: " . $e->getMessage());
}

/**
 * 5. Verificación de Sesión (Seguridad)
 */
if (!isset($_SESSION['usuario']) && !in_array($action, ['login', 'procesar'])) {
    header("Location: index.php?action=login");
    exit();
}

/**
 * 6. El Enrutador (Switch)
 */
switch ($action) {
    case 'login':     $loginCtrl->login(); break;
    case 'procesar':  $loginCtrl->procesar(); break;
    case 'logout':    session_destroy(); header("Location: index.php"); exit();
    case 'dashboard': require_once "views/dashboard_view.php"; break;

    // --- MÓDULO DE LIBROS ---
    case 'libros':            $libroCtrl->listar(); break;
    case 'agregar_libro':     $libroCtrl->agregar(); break;
    case 'guardar_libro':     $libroCtrl->guardar(); break;
    case 'editar_libro':      $libroCtrl->editar($id); break;
    case 'actualizar_libro':  $libroCtrl->actualizar(); break;
    case 'eliminar_libro':    $libroCtrl->eliminar($id); break;

    // --- MÓDULO DE SOCIOS ---
    case 'socios':            $socioCtrl->listar(); break;
    case 'agregar_socio':     $socioCtrl->agregar(); break;
    case 'guardar_socio':     $socioCtrl->guardar(); break;
    case 'editar_socio':      $socioCtrl->editar($id); break;
    case 'actualizar_socio':  $socioCtrl->actualizar(); break;
    case 'eliminar_socio':    $socioCtrl->eliminar($id); break;

    // --- MÓDULO DE EMPLEADOS ---
    case 'empleados':           $empleadoCtrl->listar(); break;
    case 'agregar_empleado':    $empleadoCtrl->agregar(); break;
    case 'guardar_empleado':    $empleadoCtrl->guardar(); break;
    case 'editar_empleado':     $empleadoCtrl->editar($id); break;
    case 'actualizar_empleado': $empleadoCtrl->actualizar(); break;
    case 'eliminar_empleado':   $empleadoCtrl->eliminar($id); break;

    // --- MÓDULO DE PRÉSTAMOS ---
    case 'prestamos':           $prestamoCtrl->listar(); break;
    case 'agregar_prestamo':    $prestamoCtrl->agregar(); break;
    case 'guardar_prestamo':    $prestamoCtrl->guardar(); break;
    case 'eliminar_prestamo':   $prestamoCtrl->eliminar($id); break;

    default:
        $loginCtrl->login();
        break;
}