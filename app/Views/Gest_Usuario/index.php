<?= $this->extend('Dashboard/template'); ?>

<?= $this->section('title') ?>
<title>Gestión de Usuarios</title>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('titulo') ?>
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1><i class="fas fa-user-cog"></i> Gestión de Usuarios</h1>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="content">

  <!-- FORMULARIO NUEVO USUARIO -->
  <div class="card card-success card-outline">
    <div class="card-header bg-success">
      <h3 class="card-title text-white"><i class="fas fa-user-plus"></i> Registrar Nuevo Usuario</h3>
    </div>
    <div class="card-body">
      <form id="formNuevoUsuario">
        <div class="form-row">
          <div class="form-group col-md-4">
            <label><i class="fas fa-user"></i> Nombre de Usuario</label>
            <input type="text" id="usuario" name="usuario" class="form-control" placeholder="Ingrese nombre de usuario" required>
          </div>

          <div class="form-group col-md-4">
            <label><i class="fas fa-lock"></i> Contraseña</label>
            <input type="password" id="clave" name="clave" class="form-control" placeholder="Ingrese contraseña" required>
          </div>

          <div class="form-group col-md-3">
            <label><i class="fas fa-users-gear"></i> Perfil</label>
            <select id="idperfil" name="idperfil" class="form-control" required>
              <!-- opciones dinámicas -->
            </select>
          </div>

          <div class="form-group col-md-1 d-flex align-items-end">
            <button type="button" id="btnAgregarUsuario" class="btn btn-success btn-sm w-100">
              <i class="fas fa-save"></i> Agregar
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- LISTADO DE USUARIOS -->
  <div class="card card-outline card-primary">
    <div class="card-header bg-primary">
      <h3 class="card-title text-white"><i class="fas fa-list"></i> Listado de Usuarios Registrados</h3>
    </div>
    <div class="card-body">
      <table id="tablaUsuarios" class="table table-bordered table-hover">
        <thead class="thead-dark">
          <tr>
            <th style="width: 5%">#</th>
            <th style="width: 20%"><i class="fas fa-user"></i> Usuario</th>
            <th style="width: 20%"><i class="fas fa-users-gear"></i> Perfil</th>
            <th style="width: 15%"><i class="fas fa-toggle-on"></i> Estado</th>
            <th style="width: 15%"><i class="fas fa-calendar-alt"></i> Creado</th>
            <th style="width: 15%"><i class="fas fa-cogs"></i> Acciones</th>
          </tr>
        </thead>
        <tbody>
          <!-- filas dinámicas -->
          <!-- Ejemplo:
          <tr>
            <td>1</td>
            <td>admin</td>
            <td><span class="badge bg-primary">Administrador</span></td>
            <td><span class="badge bg-success">ACTIVO</span></td>
            <td>2025-10-24</td>
            <td>
              <button class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></button>
              <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
            </td>
          </tr>
          -->
        </tbody>
      </table>
    </div>
  </div>

</section>

<!-- MODAL EDITAR USUARIO -->
<div class="modal fade" id="modalEditarUsuario" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content border-top border-primary">
      <form id="formEditarUsuario">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title"><i class="fas fa-user-edit"></i> Editar Usuario</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
          <input type="hidden" id="edit_idusuario" name="idusuario">

          <div class="form-group">
            <label><i class="fas fa-user"></i> Nombre de Usuario</label>
            <input type="text" id="edit_usuario" name="usuario" class="form-control">
          </div>

          <div class="form-group">
            <label><i class="fas fa-lock"></i> Contraseña</label>
            <input type="password" id="edit_clave" name="clave" class="form-control" placeholder="Dejar vacío para mantener la actual">
          </div>

          <div class="form-group">
            <label><i class="fas fa-users-gear"></i> Perfil</label>
            <select id="edit_idperfil" name="idperfil" class="form-control"></select>
          </div>

          <div class="form-group">
            <label><i class="fas fa-toggle-on"></i> Estado</label>
            <select id="edit_estado" name="estado" class="form-control">
              <option value="ACTIVO" class="text-success">ACTIVO</option>
              <option value="INACTIVO" class="text-danger">INACTIVO</option>
            </select>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
            <i class="fas fa-times"></i> Cerrar
          </button>
          <button type="submit" class="btn btn-primary btn-sm">
            <i class="fas fa-save"></i> Guardar Cambios
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('public/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
<?= $this->endSection() ?>
