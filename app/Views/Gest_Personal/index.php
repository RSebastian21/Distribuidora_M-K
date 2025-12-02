<?= $this->extend('Dashboard/template'); ?>

<!------------------------------------- TITLE ------------------------------------->
<?= $this->section('title') ?>
<title>Gestión de Personal</title>
<?= $this->endSection() ?>


<!------------------------------------- STYLES ------------------------------------->
<?= $this->section('styles'); ?>
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') ?>">
<?= $this->endSection() ?>


<!------------------------------------- TITULO ------------------------------------->
<?= $this->section('titulo') ?>
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1><i class="fas fa-users-cog"></i> Gestión de Personal</h1>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>


<!------------------------------------- CONTENIDO ------------------------------------->
<?= $this->section('content') ?>
<section class="content">
  <div class="container-fluid">

    <!-- ================= FORMULARIO DE REGISTRO ================= -->
  <div class="card card-info">
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-user-plus"></i> Registrar Personal</h3>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-4">
          <label><i class="fas fa-user"></i> Nombre:</label>
          <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombre completo del personal">
        </div>

        <div class="col-md-3">
          <label><i class="fas fa-id-card"></i> Documento:</label>
          <input type="text" id="documento_identidad" name="documento_identidad" class="form-control" placeholder="DNI o RUC">
        </div>

        <div class="col-md-3">
          <label><i class="fas fa-phone"></i> Teléfono:</label>
          <input type="text" id="telefono" name="telefono" class="form-control" placeholder="Teléfono">
        </div>

        <div class="col-md-2">
          <label><i class="fas fa-calendar-day"></i> Fecha Nac.:</label>
          <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" class="form-control">
        </div>
      </div>

      <div class="row mt-3">
        <div class="col-md-4">
          <label><i class="fas fa-envelope"></i> Email:</label>
          <input type="email" id="email" name="email" class="form-control" placeholder="Correo electrónico">
        </div>

        <div class="col-md-3">
          <label><i class="fas fa-toggle-on"></i> Estado:</label>
          <select id="estado" name="estado" class="form-control">
            <option value="ACTIVO">ACTIVO</option>
            <option value="INACTIVO">INACTIVO</option>
          </select>
        </div>

        <div class="col-md-2 d-flex align-items-end">
          <button type="button" class="btn btn-success w-100">
            <i class="fas fa-save"></i> Guardar
          </button>
        </div>

        <div class="col-md-2 d-flex align-items-end">
          <button type="button" class="btn btn-secondary w-100">
            <i class="fas fa-eraser"></i> Limpiar
          </button>
        </div>
      </div>
    </div>
  </div>

    <!-- =============== TABLA PERSONAL =============== -->
    <div class="card card-primary mt-3">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list"></i> Listado de Personal</h3>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table id="tablaPersonal" class="table table-bordered table-striped text-center">
            <thead class="thead-dark">
              <tr>
                <th>Nombre</th>
                <th>Documento</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- =============== MODAL EDITAR PERSONAL =============== -->
<div class="modal fade" id="modalEditarPersonal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h4 class="modal-title">Editar Personal</h4>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <form id="formEditarPersonal">
        <div class="modal-body">
          <input type="hidden" id="edit_idpersonal" name="idpersonal">

          <div class="row">
            <div class="col-md-6">
              <label><i class="fas fa-user"></i> Nombre:</label>
              <input type="text" id="edit_nombre" name="nombre" class="form-control">
            </div>
            <div class="col-md-3">
              <label><i class="fas fa-id-card"></i> Documento:</label>
              <input type="text" id="edit_documento_identidad" name="documento_identidad" class="form-control">
            </div>
            <div class="col-md-3">
              <label><i class="fas fa-phone"></i> Teléfono:</label>
              <input type="text" id="edit_telefono" name="telefono" class="form-control">
            </div>
          </div>

          <div class="row mt-3">
            <div class="col-md-6">
              <label><i class="fas fa-envelope"></i> Email:</label>
              <input type="email" id="edit_email" name="email" class="form-control">
            </div>
            <div class="col-md-3">
              <label><i class="fas fa-toggle-on"></i> Estado:</label>
              <select id="edit_estado" name="estado" class="form-control">
                <option value="ACTIVO">ACTIVO</option>
                <option value="INACTIVO">INACTIVO</option>
              </select>
            </div>
          </div>
        </div>

        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-primary">Guardar cambios</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>


<!------------------------------------- SCRIPTS ------------------------------------->
<?= $this->section('scripts') ?>
<script src="<?= base_url('public/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('public/dist/js/pages/mantpersonal.js') ?>"></script>
<?= $this->endSection() ?>
