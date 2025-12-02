<?= $this->extend('Dashboard/template'); ?>

<!------------------------------------- TITLE ------------------------------------->
<?= $this->section('title'); ?>
<title>Movimiento de Entrada</title>
<?= $this->endSection(); ?>

<!------------------------------------- TITULO ------------------------------------->
<?= $this->section('titulo'); ?>
<section class="content-header">
  <div class="container-fluid">
    <h1><i class="fas fa-arrow-circle-down"></i> Movimiento de Entrada</h1>
  </div>
</section>
<?= $this->endSection(); ?>

<!------------------------------------- CONTENIDO ------------------------------------->
<?= $this->section('content'); ?>
<section class="content">
  <div class="container-fluid">

    <!-- ================= DATOS GENERALES ================= -->
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-info-circle"></i> Datos Generales</h3>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-3">
            <label>Tipo de Movimiento:</label>
            <select id="idtipo_movimiento" class="form-control">
              <option value="">Seleccione...</option>
            </select>
          </div>
          <div class="col-md-3">
            <label>Número:</label>
            <input type="text" id="numero" class="form-control" placeholder="0001-000123">
          </div>
          <div class="col-md-3">
            <label>Fecha Registro:</label>
            <input type="date" id="fecha_reg" class="form-control">
          </div>
          <div class="col-md-3">
            <label>Almacén:</label>
            <select id="almacenref" class="form-control">
              <option value="">Seleccione...</option>
            </select>
          </div>
        </div>

        <div class="row mt-3">
          <div class="col-md-4">
            <label>Documento de Referencia:</label>
            <select id="iddocumento" class="form-control">
              <option value="">Seleccione...</option>
            </select>
          </div>
          <div class="col-md-4">
            <label>Glosa / Observaciones:</label>
            <input type="text" id="glosa" class="form-control">
          </div>
          <div class="col-md-2">
            <label>Estado:</label>
            <select id="estado" class="form-control">
              <option value="1">Activo</option>
              <option value="0">Anulado</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- ================= DETALLE DE ARTÍCULOS ================= -->
    <div class="card card-success mt-3">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-boxes"></i> Detalle de Artículos</h3>
      </div>
      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-5">
            <label>Artículo:</label>
            <div class="input-group">
              <input type="text" id="idexistencia_almacen" class="form-control" placeholder="Buscar artículo...">
              <button class="btn btn-outline-success" id="btnBuscarArticulo"><i class="fas fa-search"></i></button>
            </div>
          </div>
          <div class="col-md-2">
            <label>Cantidad Entrada:</label>
            <input type="number" id="entrada" class="form-control" min="1" value="1">
          </div>
          <div class="col-md-2">
            <label>Valor:</label>
            <input type="number" id="valor" class="form-control" step="0.01">
          </div>
          <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-success w-100"><i class="fas fa-plus-circle"></i> Agregar</button>
          </div>
        </div>

        <table id="tablaDetalle" class="table table-bordered table-striped text-center">
          <thead class="thead-dark">
            <tr>
              <th>Artículo</th>
              <th>Lote</th>
              <th>F. Vencimiento</th>
              <th>Cantidad</th>
              <th>Valor</th>
              <th>Acción</th>
            </tr>
          </thead>
          <tbody>
            <tr><td colspan="6">No hay artículos agregados</td></tr>
          </tbody>
        </table>

        <div class="mt-3 text-end">
          <button class="btn btn-primary"><i class="fas fa-save"></i> Guardar Movimiento</button>
          <button class="btn btn-secondary"><i class="fas fa-sync-alt"></i> Limpiar</button>
        </div>
      </div>
    </div>

    <!-- ================= LISTADO DE MOVIMIENTOS ================= -->
    <div class="card card-primary mt-3">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list"></i> Listado de Movimientos de Entrada</h3>
      </div>
      <div class="card-body">
        <table id="tablaMovimientos" class="table table-bordered table-striped text-center">
          <thead class="thead-dark">
            <tr>
              <th>ID</th>
              <th>Tipo Movimiento</th>
              <th>Número</th>
              <th>Fecha</th>
              <th>Almacén</th>
              <th>Estado</th>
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
