<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// LOGIN
$routes->group('login', function ($routes) {
    $routes->get('/', 'LoginController::index');
    $routes->post('login', 'LoginController::login');
    // Ruta para cerrar sesión desde el navbar: /login/logout
    $routes->get('logout', 'LoginController::logout');
    $routes->get('unauthorized', 'LoginController::unauthorized');
});

// HASHEOS DE CONTRASEÑAS EN METODO POST
$routes->post('hasheocontra', 'UsuarioController::HasheoContra');

//PRUEBA DE DATOS EN EL POSTMAN 
$routes->get('/obtenerusuarios', 'UsuarioController::traerUsuarios');
$routes->get('/obtenerpersonal','PersonalController::getPersonal');
$routes->get('/obtenerbarrasperfil','BarrasPerfilController::getBarrasPerfil');
$routes->get('/obtenerguias','GuiaRemisionController::getGuiasRemision');
$routes->get('/obtenerCliente', 'ClienteController::getCliente');

//VISTAS 
$routes->get('dashboard','DashboardController::index');

$routes->group('gest', ['filter' => 'AuthLogin'], function ($routes) {

    // ===== 1. GENERALES ==================================
    $routes->get('empresa', 'EmpresaController::index');              
    
    $routes->get('configuracion', 'ConfiguracionController::index');  

    // ===== 2. ALMACÉN ====================================
    // --- Movimientos ---
    $routes->get('movimientoentrada', 'MovEntradaController::index');
    $routes->get('movimientosalida', 'MovSalidaController::index');

    // --- Transferencias ---
    $routes->get('gesttransferencia', 'GestTransferenciaController::index');

    // --- Inventarios ---
    $routes->get('gestexistenciasalm', 'GestExistenciasController::index');
    $routes->get('gestalmacen', 'GestAlmacenController::index');

    // ===== 3. COMPRAS ====================================
    $routes->get('gestcompras', 'GestComprasController::index');

    // ===== 4. VENTAS =====================================
    $routes->get('gestventas', 'GestVentasController::index');
    $routes->get('gestpedido', 'GestPedidoController::index');
    $routes->get('gestcliente', 'GestClienteController::index');
    $routes->get('gesttransportista', 'GestTransportistaController::index');

    // ===== 5. LOGÍSTICA ==================================
    // --- Catálogos ---
    $routes->get('gestarticulo', 'GestArticuloController::index');

    // --- Personal ---
    $routes->get('gestpersonal', 'GestPersonalController::index');
    $routes->get('gestusuario', 'GestUsuarioController::index');
    $routes->get('gestperfiles', 'GestPerfilesController::index');

    // --- Proveedores ---
    $routes->get('gestproveedor', 'GestProveedorController::index');

    // ===== 6. DEVOLUCIONES ===============================
    $routes->get('gestdevoluciones', 'GestDevolucionesController::index');

    // ===== 7. CUENTAS POR COBRAR Y PAGAR =================
    $routes->get('gestcobros', 'GestCobrosController::index');
    $routes->get('gestpagos', 'GestPagosController::index');

    // ===== 8. FACTURACIÓN ELECTRÓNICA ====================
    $routes->get('docprocesados', 'DocProcesadosController::index');
    $routes->get('guiaremision', 'GestGuiaRemisionController::index');
    $routes->get('actaaseguramiento', 'GestActaAseguramientoController::index');
    $routes->get('gestfacturacion', 'GestFacturacionController::index');
});


//GESTION PERSONAL
$routes->group('personal', ['filter' => 'VistasFilter'], function ($routes) {
    $routes->add('getPersonal', 'PersonalController::getPersonal');
    $routes->get('getPersonalById/(:num)', 'PersonalController::getPersonalById/$1');
    $routes->post('updatePersonal', 'PersonalController::updatePersonal');
});

//GESTION TRANSPORTISTAS
$routes->group('transportista', ['filter' => 'VistasFilter'], function ($routes) {
    $routes->add('getTransportista', 'TransportistaController::getTransportista');
    $routes->get('getTransportistaById/(:num)', 'TransportistaController::getTransportistaById/$1');
    $routes->post('updateTransportista', 'TransportistaController::updateTransportista');
    $routes->post('addTransportista', 'TransportistaController::addTransportista');
    $routes->get('busqueda', 'TransportistaController::buscarTransportista');
});

//GESTION CLIENTE
$routes->group('cliente', ['filter' => 'VistasFilter'], function ($routes) {
    $routes->add('getCliente', 'ClienteController::getCliente');
    $routes->get('getClienteById/(:num)', 'ClienteController::getClienteById/$1');
    $routes->post('updateCliente', 'ClienteController::updateCliente');
    $routes->post('addCliente', 'ClienteController::addCliente');
    $routes->get('getFormasPago', 'ClienteController::getFormasPago');
    $routes->get('getZonas', 'ClienteController::getZonas');
    $routes->get('getTiposCliente', 'ClienteController::getTiposCliente');
    
});

// GESTION DESTINATARIO
$routes->group('destinatario', ['filter' => 'VistasFilter'], function ($routes) {
    $routes->get('busqueda', 'DestinatarioController::buscarDestinatario');
});

// DIRECCIONES DE DESTINATARIO
$routes->group('dirdestinatario', ['filter' => 'VistasFilter'], function ($routes) {
    $routes->get('byDestinatario/(:num)', 'DirDestinatarioController::getByDestinatario/$1');
});
