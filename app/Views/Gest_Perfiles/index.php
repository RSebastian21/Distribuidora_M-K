<?= $this->extend('Dashboard/template'); ?>

<?= $this->section('title') ?>
<title>Gestión de Perfiles</title>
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
        <h1><i class="fas fa-users-gear"></i> Gestión de Perfiles</h1>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="content">

  <!-- FORMULARIO NUEVO PERFIL -->
  <div class="card card-success card-outline">
    <div class="card-header bg-success">
      <h3 class="card-title text-white"><i class="fas fa-user-shield"></i> Registrar Nuevo Perfil</h3>
    </div>
    <div class="card-body">
      <form id="formNuevoPerfil">
        <div class="form-row">
          <div class="form-group col-md-4">
            <label><i class="fas fa-id-badge"></i> Nombre del Perfil</label>
            <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Ejemplo: Administrador, Ventas, Almacén..." required>
          </div>
          <div class="form-group col-md-6">
            <label><i class="fas fa-align-left"></i> Descripción</label>
            <input type="text" id="descripcion" name="descripcion" class="form-control" placeholder="Breve descripción del perfil o funciones">
          </div>
          <div class="form-group col-md-2 d-flex align-items-end">
            <button type="button" class="btn btn-success btn-sm w-100">
              <i class="fas fa-save"></i> Agregar
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- LISTADO DE PERFILES -->
  <div class="card card-outline card-primary">
    <div class="card-header bg-primary">
      <h3 class="card-title text-white"><i class="fas fa-list"></i> Listado de Perfiles Registrados</h3>
    </div>
    <div class="card-body">
      <table id="tablaPerfiles" class="table table-bordered table-hover">
        <thead class="thead-dark">
          <tr>
            <th style="width: 5%">#</th>
            <th style="width: 20%"><i class="fas fa-user-tag"></i> Nombre</th>
            <th style="width: 50%"><i class="fas fa-align-left"></i> Descripción</th>
            <th style="width: 10%"><i class="fas fa-toggle-on"></i> Estado</th>
            <th style="width: 15%"><i class="fas fa-cogs"></i> Acciones</th>
          </tr>
        </thead>
        <tbody>
          <!-- Ejemplo de filas (dinámicas en ejecución) -->
          <!--
          <tr>
            <td>1</td>
            <td><span class="badge bg-primary">Administrador</span></td>
            <td>Acceso total al sistema y configuración general</td>
            <td><span class="badge bg-success">ACTIVO</span></td>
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

<!-- MODAL EDITAR PERFIL -->
<div class="modal fade" id="modalEditarPerfil" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content border-top border-primary">
      <form id="formEditarPerfil">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title"><i class="fas fa-pen-square"></i> Editar Perfil</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
          <input type="hidden" id="edit_idperfil" name="idperfil">

          <div class="form-group">
            <label><i class="fas fa-user-tag"></i> Nombre del Perfil</label>
            <input type="text" id="edit_nombre" name="nombre" class="form-control">
          </div>

          <div class="form-group">
            <label><i class="fas fa-align-left"></i> Descripción</label>
            <textarea id="edit_descripcion" name="descripcion" class="form-control" rows="2" placeholder="Breve descripción..."></textarea>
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
