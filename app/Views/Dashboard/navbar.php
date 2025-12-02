<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
    </li>
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
    <!-- Navbar Search -->
    <li class="nav-item">
      <div class="navbar-search-block">
        <form class="form-inline">
          <div class="input-group input-group-sm">
            <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
            <div class="input-group-append">
              <button class="btn btn-navbar" type="submit">
                <i class="fas fa-search"></i>
              </button>
              <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
        </form>
      </div>
    </li>
    <!-- Íconos del lado derecho -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item mr-n2">
        <a class="nav-link" href="#" title="Usuario">
          <i class="fas fa-user-circle fa-lg text-info"></i>
        </a>
      </li>

      <li class="nav-item mr-n2">
        <a class="nav-link" href="#" title="Cambiar Almacén">
          <i class="fas fa-warehouse fa-lg text-warning"></i>
        </a>
      </li>

      <li class="nav-item mr-n2">
        <a class="nav-link" href="#" title="Cambiar Clave">
          <i class="fas fa-key fa-lg text-success"></i>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="<?= base_url('login/logout') ?>" id="btnSalir" title="Salir">
          <i class="fas fa-door-open fa-lg text-danger"></i>
        </a>
      </li>
    </ul>
</nav>