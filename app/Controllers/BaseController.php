<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Models\BarrasPerfilModel;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    protected $session;
    /**
     * Menu cargado para el perfil actual (guardado en sesión)
     *
     * @var array|null
     */
    protected $menu;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.

        // E.g.: $this->session = service('session');
        // Cargar sesión y menú de navegación para que esté disponible globalmente (se guarda en sesión)
        $this->session = service('session');
        try {
            $idperfil = $this->session->get('idperfil') ?? null;

            // Sólo cargar y guardar en sesión si no existe ya para evitar consultas repetidas
            if (empty($this->session->get('menu'))) {
                $barrasModel = new BarrasPerfilModel();
                $menu = $barrasModel->getMenuByPerfil($idperfil);
                // Guardar menú en sesión para acceso desde vistas sin necesidad de pasarlo en cada controlador
                $this->session->set('menu', $menu);
            }
        } catch (\Throwable $e) {
            // No llamar a funciones de salida en initController; solo loguear si es posible
            if (function_exists('log_message')) {
                log_message('error', 'BaseController: error cargando menú - ' . $e->getMessage());
            }
        }
    }
}
