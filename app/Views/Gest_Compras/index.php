<?= $this->extend('Dashboard/template'); ?>

<!------------------------------------- TITLE ------------------------------------->
<?= $this->section('title') ?>
<title>Gestión de Compras</title>
<?= $this->endSection() ?>

<!------------------------------------- STYLE ------------------------------------->
<?= $this->section('styles') ?>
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
        <h1><i class="fas fa-shopping-cart"></i> &nbsp;Gestión de Compras</h1>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

<!------------------------------------- CONTENIDO ------------------------------------->
<?= $this->section('content') ?>
<section class="content">
  <div class="row">
    <div class="col-md-12">

      <!-- ==================== DETALLE DE COMPRA ==================== -->
      <div class="card card-primary" style="border-radius: 15px; margin-bottom: 20px;">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-file-invoice"></i> &nbsp; Detalle de la Compra</h3>
        </div>
        <div class="card-body">
          <form id="formCompra">
            <div class="row">
              <div class="form-group col-sm-4">
                <label><i class="fas fa-hashtag"></i> N° Documento</label>
                <input type="text" class="form-control" id="numero" name="numero" placeholder="0001-000123" required>
              </div>
              <div class="form-group col-sm-4">
                <label><i class="fas fa-file-alt"></i> Tipo Documento</label>
                <select id="iddocumento" name="iddocumento" class="custom-select">
                  <option value="">Seleccione...</option>
                  <option value="1">Factura</option>
                  <option value="2">Boleta</option>
                  <option value="3">Nota Crédito</option>
                </select>
              </div>
              <div class="form-group col-sm-4">
                <label><i class="fas fa-clipboard-list"></i> Orden de Compra</label>
                <input type="text" class="form-control" id="orden_compra" name="orden_compra" placeholder="OC-000123">
              </div>
            </div>

            <div class="row">
              <div class="form-group col-sm-4">
                <label><i class="fas fa-calendar-day"></i> Fecha Documento</label>
                <input type="date" class="form-control" id="fecha_doc" name="fecha_doc" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>">
              </div>
              <div class="form-group col-sm-4">
                <label><i class="fas fa-calendar-check"></i> Fecha Vencimiento</label>
                <input type="date" class="form-control" id="fecha_vcto" name="fecha_vcto" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>">
              </div>
              <div class="form-group col-sm-4">
                <label><i class="fas fa-exchange-alt"></i> Tipo de Cambio</label>
                <input type="number" class="form-control" id="tpcambio" name="tpcambio" step="0.001" value="1.000">
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- ==================== PROVEEDOR Y CONDICIONES ==================== -->
      <div class="card card-success" style="border-radius: 15px; margin-bottom: 20px;">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-truck-loading"></i>&nbsp; Datos del Proveedor y Condiciones</h3>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="form-group col-sm-5">
              <label><i class="fas fa-user-tie"></i> Proveedor</label>
              <select id="idproveedor" name="idproveedor" class="custom-select">
                <option value="">Seleccione un proveedor...</option>
              </select>
            </div>

            <div class="form-group col-sm-3">
              <label><i class="fas fa-money-check-alt"></i> Forma de Pago</label>
              <select id="idforma_pago" name="idforma_pago" class="custom-select">
                <option value="">Seleccione...</option>
                <option value="1">Contado</option>
                <option value="2">Crédito</option>
                <option value="3">Transferencia</option>
              </select>
            </div>

            <div class="form-group col-sm-2">
              <label><i class="fas fa-coins"></i> Moneda</label>
              <select id="idmoneda" name="idmoneda" class="custom-select">
                <option value="1">Soles</option>
                <option value="2">Dólares</option>
              </select>
            </div>

            <div class="form-group col-sm-2">
              <label><i class="fas fa-warehouse"></i> Almacén</label>
              <select id="idalmacen" name="idalmacen" class="custom-select">
                <option value="">Seleccione...</option>
                <option value="1">Principal</option>
                <option value="2">Secundario</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      <!-- ==================== TOTALES Y GLOSA ==================== -->
      <div class="card card-warning" style="border-radius: 15px; margin-bottom: 20px;">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-calculator"></i> &nbsp; Totales y Glosa</h3>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-sm-3">
              <div class="form-group">
                <label><i class="fas fa-file-invoice-dollar"></i> Monto Gravado</label>
                <input type="number" step="0.01" class="form-control" id="mto_gravado" name="mto_gravado">
              </div>
            </div>
            <div class="col-sm-3">
              <div class="form-group">
                <label><i class="fas fa-percentage"></i> IGV</label>
                <input type="number" step="0.01" class="form-control" id="mto_igv" name="mto_igv">
              </div>
            </div>
            <div class="col-sm-3">
              <div class="form-group">
                <label><i class="fas fa-tag"></i> Descuento</label>
                <input type="number" step="0.01" class="form-control" id="mto_descuento" name="mto_descuento">
              </div>
            </div>
            <div class="col-sm-3">
              <div class="form-group">
                <label><i class="fas fa-equals"></i> Total</label>
                <input type="number" step="0.01" class="form-control" id="mto_total" name="mto_total" readonly>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="form-group col-sm-12">
              <label><i class="fas fa-comment-dots"></i> Glosa / Observación</label>
              <textarea class="form-control" id="glosa" name="glosa" rows="2" placeholder="Escriba un comentario..."></textarea>
            </div>
          </div>

          <!-- BOTONES DE ACCIÓN -->
          <div class="row">
            <div class="col-sm-4">
              <button type="submit" class="btn btn-block btn-primary">
                <i class="fas fa-save"></i> &nbsp;Registrar Compra
              </button>
            </div>
            <div class="col-sm-4">
              <button type="reset" class="btn btn-block btn-warning">
                <i class="fas fa-eraser"></i> &nbsp;Limpiar Campos
              </button>
            </div>
            <div class="col-sm-4">
              <button type="button" class="btn btn-block btn-danger">
                <i class="fas fa-times"></i> &nbsp;Cancelar
              </button>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<?= $this->endSection() ?>

<!------------------------------------- SCRIPT ------------------------------------->
<?= $this->section('scripts') ?>
<script src="<?= base_url('public/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') ?>"></script>
<?= $this->endSection() ?>
