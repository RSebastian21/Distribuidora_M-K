<?= $this->extend('Dashboard/template'); ?>

<!------------------------------------- TITLE ------------------------------------->
<?= $this->section('title'); ?>
<title>Mantenimiento de Almacenes</title>
<?= $this->endSection(); ?>


<!------------------------------------- STYLES ------------------------------------->
<?= $this->section('styles'); ?>
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') ?>">

<style>
  .section-title {
    background: #007bff;
    color: white;
    padding: 8px 15px;
    border-radius: 5px 5px 0 0;
    font-weight: bold;
  }
</style>
<?= $this->endSection(); ?>


<!------------------------------------- TITULO ------------------------------------->
<?= $this->section('titulo'); ?>
<section class="content-header">
  <div class="container-fluid">
    <h1><i class="fas fa-warehouse"></i> Mantenimiento de Almacenes</h1>
  </div>
</section>
<?= $this->endSection(); ?>


<!------------------------------------- CONTENIDO ------------------------------------->
<?= $this->section('content'); ?>
<section class="content">
  <div class="container-fluid">

    <!-- ================= REGISTRO DE NUEVO ALMACÉN ================= -->
    <div class="card">
      <div class="section-title"><i class="fas fa-plus-circle"></i> Registrar Nuevo Almacén</div>
      <div class="card-body">
        <form id="formAlmacen">
          <div class="row">
            <div class="col-md-4">
              <label>Descripción:</label>
              <input type="text" name="descripcion" class="form-control" placeholder="Nombre del almacén" required>
            </div>

            <div class="col-md-4">
              <label>Sucursal:</label>
              <select name="idsucursal" class="form-control" required>
                <option value="">Seleccione una sucursal</option>
                <!-- Aquí puedes cargar las sucursales desde tu controlador -->
              </select>
            </div>

            <div class="col-md-2">
              <label>¿Es Virtual?</label>
              <select name="es_virtual" class="form-control">
                <option value="0">No</option>
                <option value="1">Sí</option>
              </select>
            </div>

            <div class="col-md-2">
              <label>Estado:</label>
              <select name="estado" class="form-control">
                <option value="1">Activo</option>
                <option value="0">Inactivo</option>
              </select>
            </div>
          </div>

          <div class="text-end mt-3">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
          </div>
        </form>
      </div>
    </div>

    <!-- ================= LISTADO DE ALMACENES ================= -->
    <div class="card card-primary mt-4">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list"></i> Listado de Almacenes</h3>
      </div>
      <div class="card-body">
        <table id="tablaAlmacenes" class="table table-bordered table-striped">
          <thead class="thead-dark text-center">
            <tr>
              <th>Descripción</th>
              <th>Sucursal</th>
              <th>Es Virtual</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody class="text-center"></tbody>
        </table>
      </div>
    </div>

  </div>
</section>
<?= $this->endSection(); ?>


<!------------------------------------- SCRIPTS ------------------------------------->
<?= $this->section('scripts'); ?>
<script src="<?= base_url('public/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') ?>"></script>

<?= $this->endSection(); ?>
