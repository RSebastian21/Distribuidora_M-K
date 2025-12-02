<?= $this->extend('Dashboard/template'); ?>

<!------------------------------------- TITLE ------------------------------------->
<?= $this->section('title'); ?>
<title>Existencias de Almacén</title>
<?= $this->endSection(); ?>


<!------------------------------------- STYLES ------------------------------------->
<?= $this->section('styles'); ?>
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') ?>">

<style>
  .section-title {
    background: #28a745;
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
    <h1><i class="fas fa-boxes"></i> Existencias en Almacén</h1>
  </div>
</section>
<?= $this->endSection(); ?>


<!------------------------------------- CONTENIDO ------------------------------------->
<?= $this->section('content'); ?>
<section class="content">
  <div class="container-fluid">

    <!-- ================= FILTROS ================= -->
    <div class="card card-success">
      <div class="section-title"><i class="fas fa-filter"></i> Filtros de Búsqueda</div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-4">
            <label for="empresa">Empresa</label>
            <select id="empresa" class="form-control">
              <option value="">Seleccione empresa</option>
            </select>
          </div>

          <div class="col-md-4">
            <label for="sucursal">Sucursal</label>
            <select id="sucursal" class="form-control">
              <option value="">Seleccione sucursal</option>
            </select>
          </div>

          <div class="col-md-4">
            <label for="almacen">Almacén</label>
            <select id="almacen" class="form-control">
              <option value="">Seleccione almacén</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- ================= LISTADO DE EXISTENCIAS ================= -->
    <div class="card card-success mt-3">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-clipboard-list"></i> Listado de Existencias</h3>
      </div>
      <div class="card-body">
        <table id="tablaExistencias" class="table table-bordered table-striped">
          <thead class="thead-dark text-center">
            <tr>
              <th>ID</th>
              <th>Artículo</th>
              <th>Lote</th>
              <th>Cant.</th>
              <th>F. Vencimiento</th>
              <th>Ubicación</th>
              <th>P. Compra</th>
              <th>P. Venta</th>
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
