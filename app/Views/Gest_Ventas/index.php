<?= $this->extend('Dashboard/template'); ?>

<!------------------------------------- TITLE ------------------------------------->
<?= $this->section('title') ?>
<title>Gestión de Ventas</title>
<?= $this->endSection() ?>


<!------------------------------------- STYLES ------------------------------------->
<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') ?>">
<?= $this->endSection() ?>


<!------------------------------------- TITULO ------------------------------------->
<?= $this->section('titulo') ?>
<section class="content-header">
  <div class="container-fluid">
    <h1><i class="fas fa-cash-register"></i> &nbsp;Gestión de Ventas</h1>
  </div>
</section>
<?= $this->endSection() ?>


<!------------------------------------- CONTENIDO ------------------------------------->
<?= $this->section('content') ?>
<section class="content">
  <div class="container-fluid">

    <!-- ================= SECCIÓN PRINCIPAL: DATOS + CLIENTE + TOTALES (LATERAL) ================= -->
    <div class="row">
      <!-- ======= IZQUIERDA: DATOS GENERALES + CLIENTE ======= -->
      <div class="col-md-9">
        <!-- DATOS GENERALES -->
        <div class="card card-primary" style="border-radius: 20px; margin-bottom: 20px;">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-file-invoice"></i> &nbsp;Datos Generales</h3>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 mb-2">
                <label><i class="fas fa-file-alt"></i> Tipo Documento</label>
                <select id="iddocumento" class="form-control">
                  <option value="">Seleccione...</option>
                </select>
              </div>
              <div class="col-md-6 mb-2">
                <label><i class="fas fa-hashtag"></i> Número</label>
                <input type="text" id="numero" class="form-control" placeholder="0001-000001">
              </div>
              <div class="col-md-6 mb-2">
                <label><i class="fas fa-calendar-alt"></i> Fecha Emisión</label>
                <input type="date" id="fecha_doc" class="form-control" value="<?= date('Y-m-d') ?>">
              </div>
              <div class="col-md-6 mb-2">
                <label><i class="fas fa-calendar-check"></i> Fecha Vencimiento</label>
                <input type="date" id="fecha_vcto" class="form-control" value="<?= date('Y-m-d') ?>">
              </div>
            </div>
          </div>
        </div>

        <!-- CLIENTE Y CONDICIONES -->
        <div class="card card-success" style="border-radius: 20px; margin-bottom: 20px;">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-user"></i> &nbsp;Cliente y Condiciones</h3>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 mb-2">
                <label><i class="fas fa-user-tag"></i> Cliente</label>
                <select id="idcliente" class="form-control select2">
                  <option value="">Seleccione...</option>
                </select>
              </div>
              <div class="col-md-3 mb-2">
                <label><i class="fas fa-money-bill-wave"></i> Moneda</label>
                <select id="idmoneda" class="form-control">
                  <option value="1">Soles</option>
                  <option value="2">Dólares</option>
                </select>
              </div>
              <div class="col-md-3 mb-2">
                <label><i class="fas fa-exchange-alt"></i> T/Cambio</label>
                <input type="number" step="0.001" id="tpcambio" class="form-control" value="1.000">
              </div>
              <div class="col-md-5 mb-2">
                <label><i class="fas fa-hand-holding-usd"></i> Forma de Pago</label>
                <select id="idforma_pago" class="form-control">
                  <option value="">Seleccione...</option>
                </select>
              </div>
              <div class="col-md-7 mb-2">
                <label><i class="fas fa-comment-dots"></i> Glosa / Observación</label>
                <input type="text" id="glosa" class="form-control" placeholder="Escriba una glosa...">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ======= DERECHA: PANEL TOTALES ======= -->
      <div class="col-md-3">
        <div class="card card-warning" style="border-radius: 20px;">
          <div class="card-header text-center">
            <h3 class="card-title"><i class="fas fa-coins"></i> &nbsp;Totales</h3>
          </div>
          <div class="card-body">
            <div class="form-group">
              <label><i class="fas fa-money-bill-wave"></i> Subtotal</label>
              <input type="text" id="mto_gravado" class="form-control text-right" readonly>
            </div>
            <div class="form-group">
              <label><i class="fas fa-percentage"></i> IGV</label>
              <input type="text" id="mto_igv" class="form-control text-right" readonly>
            </div>
            <div class="form-group">
              <label><i class="fas fa-calculator"></i> Total</label>
              <input type="text" id="mto_total" class="form-control text-right" readonly>
            </div>

            <!-- BOTONES DE ACCIÓN -->
            <div class="mt-5">
              <button class="btn btn-block btn-success mb-2">
                <i class="fas fa-save"></i> Registrar Venta
              </button>
              <button class="btn btn-block btn-warning mb-2">
                <i class="fas fa-eraser"></i> Limpiar
              </button>
              <a href="<?= base_url('gest_ventas') ?>" class="btn btn-block btn-danger">
                <i class="fas fa-times"></i> Cancelar
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>


    <!-- ================= 3. DETALLE DE PRODUCTOS ================= -->
    <div class="card card-info" style="border-radius: 20px; margin-bottom: 20px;">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-boxes"></i> &nbsp;Detalle de Productos</h3>
      </div>
      <div class="card-body">
        <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalProductos">
          <i class="fas fa-plus-circle"></i> Agregar Producto
        </button>

        <table id="tablaDetalle" class="table table-bordered table-striped text-center">
          <thead class="thead-dark">
            <tr>
              <th>Código</th>
              <th>Descripción</th>
              <th>U.M.</th>
              <th>Cantidad</th>
              <th>Precio Unit.</th>
              <th>Descuento %</th>
              <th>IGV</th>
              <th>Total</th>
              <th>Acción</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>

</section>


<!-- ================= MODAL PRODUCTOS ================= -->
<div class="modal fade" id="modalProductos" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="fas fa-search"></i> Seleccionar Producto</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <table id="tablaProductos" class="table table-bordered table-striped text-center">
          <thead class="thead-dark">
            <tr>
              <th>Código</th>
              <th>Descripción</th>
              <th>U.M.</th>
              <th>Precio</th>
              <th>Stock</th>
              <th>Acción</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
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
<?= $this->endSection() ?>