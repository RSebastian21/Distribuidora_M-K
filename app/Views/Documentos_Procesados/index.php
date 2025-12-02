<?= $this->extend('Dashboard/template'); ?>

<!------------------------------------- TITLE ------------------------------------->
<?= $this->section('title'); ?>
<title>Documentos Procesados</title>
<?= $this->endSection(); ?>


<!------------------------------------- STYLES ------------------------------------->
<?= $this->section('styles'); ?>
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') ?>">
<?= $this->endSection(); ?>


<!------------------------------------- TITULO ------------------------------------->
<?= $this->section('titulo'); ?>
<section class="content-header">
  <div class="container-fluid">
    <h1><i class="fas fa-file-invoice"></i> Documentos Procesados</h1>
  </div>
</section>
<?= $this->endSection(); ?>


<!------------------------------------- CONTENIDO ------------------------------------->
<?= $this->section('content'); ?>
<section class="content">
  <div class="container-fluid">

    <!-- ================= FILTROS ================= -->
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-filter"></i> Filtros de Búsqueda</h3>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-3">
            <label>Tipo Documento:</label>
            <select id="tipo_doc" class="form-control">
              <option value="">Todos</option>
              <option value="Factura">Factura</option>
              <option value="Boleta">Boleta</option>
              <option value="Guía de Remisión">Guía de Remisión</option>
              <option value="Nota de Crédito">Nota de Crédito</option>
            </select>
          </div>

          <div class="col-md-3">
            <label>Estado SUNAT:</label>
            <select id="estado_sunat" class="form-control">
              <option value="">Todos</option>
              <option value="1">Aceptado</option>
              <option value="0">Rechazado</option>
              <option value="2">Pendiente</option>
            </select>
          </div>

          <div class="col-md-3">
            <label>Fecha Desde:</label>
            <input type="date" id="fecha_desde" class="form-control">
          </div>

          <div class="col-md-3">
            <label>Fecha Hasta:</label>
            <input type="date" id="fecha_hasta" class="form-control">
          </div>
        </div>

        <div class="row mt-3 text-end">
          <div class="col-md-12">
            <button class="btn btn-primary"><i class="fas fa-search"></i> Buscar</button>
            <button class="btn btn-secondary"><i class="fas fa-sync-alt"></i> Limpiar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- ================= TABLA DE DOCUMENTOS ================= -->
    <div class="card card-primary mt-3">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list"></i> Listado de Documentos Procesados</h3>
      </div>

      <div class="card-body">
        <table id="tablaDocumentos" class="table table-bordered table-striped text-center">
          <thead class="thead-dark">
            <tr>
              <th>ID</th>
              <th>Tipo</th>
              <th>Número</th>
              <th>Cliente / Proveedor</th>
              <th>Fecha Emisión</th>
              <th>Total</th>
              <th>Estado SUNAT</th>
              <th>Código SUNAT</th>
              <th>Fecha Envío</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody></tbody>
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
<script src="<?= base_url('public/plugins/datatables-buttons/js/dataTables.buttons.min.js') ?>"></script>
<?= $this->endSection(); ?>
