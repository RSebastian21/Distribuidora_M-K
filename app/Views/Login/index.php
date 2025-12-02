<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Distribuidora M&K</title>

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?= base_url('public/plugins/fontawesome-free/css/all.min.css') ?>" />
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="<?= base_url('public/plugins/icheck-bootstrap/icheck-bootstrap.min.css') ?>" />
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= base_url('public/dist/css/adminlte.min.css') ?>" />
  <!-- SweetAlert -->
  <link rel="stylesheet" href="<?= base_url('public/plugins/sweetalert2/sweetalert2.min.css') ?>" />

  <style>
    body {
      background: #f0f2f5;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "Source Sans Pro", sans-serif;
    }

    .login-box {
      width: 380px;
    }

    .card {
      border-radius: 12px;
      border: none;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }
    .card-header {
      border-bottom: none;
      background: #ffffff;
      border-radius: 12px 12px 0 0;
    }
    .login-box-msg {
      font-size: 15px;
      font-weight: 500;
      color: #555;
    }
    .form-control {
      border-radius: 30px 0 0 30px;
      padding: 12px;
      border: 1px solid #dcdcdc;
    }
    .form-control:focus {
      border-color: #1f3c88;
      box-shadow: 0 0 0 0.2rem rgba(31, 60, 136, .25);
    }
    .input-group-text {
      border-radius: 0 30px 30px 0;
      background: #f8f9fa;
      border: 1px solid #dcdcdc;
    }
    .logo-login {
      width: 300px;
      height: auto;
      margin-bottom: 1px;
    }
    .btn-primary {
      border-radius: 30px;
      padding: 12px;
      font-weight: 600;
      background: #1f3c88;
      border: none;
      transition: 0.3s ease-in-out;
    }
    .btn-primary:hover {
      background: #163172;
      transform: translateY(-2px);
    }
    select.form-control {
      height: 50px;
      border-radius: 30px 0 0 30px;
      padding: 10px 15px;
      font-size: 15px;
      line-height: 1.5;
    }
  </style>
</head>
<body class="hold-transition login-page">
  <div class="login-box">
    <div class="card card-outline card-primary">
      <div class="card-header text-center">
        <img src="<?= base_url('public/dist/img/login/logo.png') ?>" alt="Logo Distribuidora M&K" class="logo-login">
      </div>

      <div class="card-body">
        <p class="login-box-msg">Bienvenido</p>
        <form onsubmit="return false;">
          
          <!-- Select Usuario -->
          <div class="input-group mb-3">
            <select class="form-control" id="cbousuario" name="cbousuario">
              <?php foreach ($usuarios as $usuario): ?>
                <option value="<?= $usuario['idusuario'] ?>"><?= $usuario['descripcion'] ?></option>
              <?php endforeach; ?>
            </select>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-user"></span>
              </div>
            </div>
          </div>
          <!-- Contraseña -->
          <div class="input-group mb-3">
            <input type="password" class="form-control" placeholder="password" id="txtpassword" name="txtpassword" autocomplete="current-password">
            <div class="input-group-append">
              <div class="input-group-text" id="togglePassword" style="cursor:pointer;">
                <i id="icon-eye" class="fas fa-eye d-none"></i>
                <i id="icon-lock" class="fas fa-lock"></i>
              </div>
            </div>
          </div>
          <!-- Remember y botón -->
          <div class="row">
            <div class="col-8">
              <div class="icheck-primary">
                <input type="checkbox" id="remember">
                <label for="remember">
                  Remember Me
                </label>
              </div>
            </div>
            <div class="col-12 mt-2">
              <button type="button" class="btn btn-primary btn-block" onclick="loguear()">
                <i class="fa-regular fa-arrow-right-to-bracket me-2"></i>Sign In
              </button>
            </div>
          </div>
        </form>

      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="<?= base_url('public/plugins/jquery/jquery.min.js') ?>"></script>
  <script src="<?= base_url('public/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= base_url('public/dist/js/adminlte.min.js') ?>"></script>
  <script src="<?= base_url('public/plugins/sweetalert2/sweetalert2.min.js') ?>"></script>
  <script>
    var URLPY = '<?= base_url('') ?>';
  </script>
  <script src="<?= base_url('public/dist/js/pages/login.js') ?>"></script>
</body>
</html>
