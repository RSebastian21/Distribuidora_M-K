<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="." class="brand-link">
      <img src="<?=base_url('public/dist/img/login/carro.png') ?>" alt="Logo M&K" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Distribuciones M&k</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <br>
      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Render menu padres y sus hijos (soporta N niveles) -->
          <?php
      // Si no se pasó $menu desde el controlador, intentamos obtenerlo desde la sesión
      if (!isset($menu) || !is_array($menu)) {
        $session = session();
        $menu = $session->get('menu');

        // Si la sesión no tiene el menú, lo cargamos desde el modelo y lo guardamos en sesión
        if (empty($menu) || !is_array($menu)) {
          try {
            $idperfil = $session->get('idperfil') ?? null;
            $BarrasModel = new \App\Models\BarrasPerfilModel();
            $menu = $BarrasModel->getMenuByPerfil($idperfil);
            // Guardar en sesión para próximas peticiones
            $session->set('menu', $menu);
          } catch (\Throwable $e) {
            // Para evitar que la vista falle, dejamos un menú vacío y registramos el error si es posible
            $menu = [];
            if (function_exists('log_message')) {
              log_message('error', 'Aside: error cargando menú - ' . $e->getMessage());
            }
          }
        }
      }

      // Función recursiva para renderizar nodos y marcar el item activo / expandir según la ruta actual
      if (!function_exists('render_menu_nodes')) {
        function render_menu_nodes($nodes, $currentPath)
        {
          foreach ($nodes as $node) {
            $hasChildren = !empty($node['children']);
            $rutaRaw = $node['ruta'] ?? '';
            $rutaEsc = esc($rutaRaw ?: '#');
            // Normalizar ruta para comparación: quitar base_url y slashes
            $nodePath = trim(str_replace(base_url(), '', $rutaRaw), '/');
            $nodePath = ltrim($nodePath, '/');

            // Comparar con la ruta actual
            $isExact = ($nodePath !== '' && $nodePath === $currentPath);

            // Render children and determine if any child is active
            $childActive = false;
            $childrenHtml = '';
            if ($hasChildren) {
              // Capture output of children rendering to check active state
              ob_start();
              render_menu_nodes($node['children'], $currentPath);
              $childrenHtml = ob_get_clean();
              // If childrenHtml contains 'nav-link active' then a child is active
              if (strpos($childrenHtml, 'nav-link active') !== false || strpos($childrenHtml, 'menu-open') !== false) {
                $childActive = true;
              }
            }

            $isActive = $isExact || $childActive;

            $liClasses = 'nav-item' . ($hasChildren ? ' has-treeview' : '') . ($isActive && $hasChildren ? ' menu-open' : '');
            $aClasses = 'nav-link' . ($isActive ? ' active' : '');

            echo "<li class=\"$liClasses\">";
            echo "<a href=\"" . base_url($rutaRaw) . "\" class=\"$aClasses\">";
            echo "<i class=\"nav-icon " . esc($node['logo'] ?? 'fas fa-circle') . "\"></i>";
            echo "<p>" . esc($node['descripcion'] ?? 'Sin título');
            if ($hasChildren) {
              echo " <i class=\"right fas fa-angle-left\"></i>";
            }
            echo "</p></a>";

            if ($hasChildren) {
              echo "<ul class=\"nav nav-treeview\">";
              echo $childrenHtml;
              echo "</ul>";
            }

            echo "</li>";
          }
        }
      }

      $currentPath = ltrim(service('uri')->getPath(), '/');
      if (isset($menu) && is_array($menu) && count($menu) > 0) {
        // Start rendering and active detection
        render_menu_nodes($menu, $currentPath);
      } else {
        echo '<li class="nav-item"><a href="#" class="nav-link"><p>No hay elementos de menú</p></a></li>';
      }
          ?>

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>