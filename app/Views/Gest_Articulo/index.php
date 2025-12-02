<?= $this->extend('Dashboard/template'); ?>

<!------------------------------------- TITLE ------------------------------------->
<?= $this->section('title'); ?>
<title>Mantenimiento de Artículos</title>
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
    <h1><i class="fas fa-pills"></i> Mantenimiento de Artículos</h1>
  </div>
</section>
<?= $this->endSection(); ?>


<!------------------------------------- CONTENIDO ------------------------------------->
<?= $this->section('content'); ?>
<section class="content">
  <div class="container-fluid">

    <!-- ================= FORMULARIO DE REGISTRO ================= -->
    <div class="card card-primary">
      <div class="section-title"><i class="fas fa-plus-circle"></i> Registrar / Editar Artículo</div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <label>Descripción:</label>
            <input type="text" class="form-control" id="descripcion" placeholder="Nombre comercial o genérico">
          </div>

          <div class="col-md-3">
            <label>Unidad de Medida:</label>
            <select id="idunidad_medid" class="form-control">
              <option value="">Seleccione...</option>
            </select>
          </div>

          <div class="col-md-3">
            <label>Clasificación:</label>
            <select id="idclasificacion" class="form-control">
              <option value="">Seleccione...</option>
            </select>
          </div>
        </div>

        <div class="row mt-3">
          <div class="col-md-3">
            <label>Línea:</label>
            <select id="idlinea" class="form-control">
              <option value="">Seleccione...</option>
            </select>
          </div>

          <div class="col-md-3">
            <label>Afectación IGV:</label>
            <select id="idtipo_afectacion_igv" class="form-control">
              <option value="">Seleccione...</option>
            </select>
          </div>

          <div class="col-md-3">
            <label>Registro Sanitario:</label>
            <input type="text" id="registro_sanitario" class="form-control">
          </div>

          <div class="col-md-3">
            <label>Estado:</label>
            <select id="estado" class="form-control">
              <option value="1">Activo</option>
              <option value="0">Inactivo</option>
            </select>
          </div>
        </div>

        <div class="row mt-3">
          <div class="col-md-4">
            <label>Principio Activo:</label>
            <input type="text" id="principio_activo" class="form-control">
          </div>

          <div class="col-md-4">
            <label>Acción Terapéutica / Uso:</label>
            <input type="text" id="accion_terapeutica_uso" class="form-control">
          </div>

          <div class="col-md-4">
            <label>Porcentaje de Ganancia:</label>
            <input type="number" id="porc_ganancia" class="form-control" step="0.01">
          </div>
        </div>

        <div class="row mt-3">
          <div class="col-md-3">
            <label>Cod. DIGEMID:</label>
            <input type="text" id="coddigemid" class="form-control">
          </div>
          <div class="col-md-5">
            <label>Nombre DIGEMID:</label>
            <input type="text" id="nom_digemid" class="form-control">
          </div>
          <div class="col-md-4">
            <label>Cod. EAN (Barras):</label>
            <input type="text" id="cod_ean" class="form-control">
          </div>
        </div>

        <div class="mt-3 text-end">
          <button class="btn btn-success"><i class="fas fa-save"></i> Guardar</button>
          <button class="btn btn-secondary"><i class="fas fa-sync-alt"></i> Limpiar</button>
        </div>
      </div>
    </div>

    <!-- ================= LISTADO DE ARTÍCULOS ================= -->
    <div class="card card-primary mt-3">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list"></i> Listado de Artículos</h3>
      </div>
      <div class="card-body">
        <table id="tablaArticulos" class="table table-bordered table-striped">
          <thead class="thead-dark text-center">
            <tr>
              <th>ID</th>
              <th>Descripción</th>
              <th>U.M.</th>
              <th>Clasificación</th>
              <th>Registro Sanitario</th>
              <th>Ganancia %</th>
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
