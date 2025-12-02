
Tú dijiste:
<?= $this->extend('Dashboard/template'); ?>

<?= $this->section('title') ?>
<title>Gestión de Facturación Electrónica</title>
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
      <div class="col-sm-12">
        <h1><i class="fas fa-file-invoice"></i> Facturación Electrónica</h1>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="content">


  <!-- ================= CABECERA FACTURA ================= -->
  <div class="card card-outline card-primary">
    <div class="card-header bg-primary">
      <h3 class="card-title text-white"><i class="fas fa-file-circle-plus"></i> Nueva Factura Electrónica</h3>
    </div>

    <div class="card-body">
      <form id="formFactura">
        <div class="row">
          <!-- Datos principales -->
          <div class="col-md-9">
            <div class="form-row">
              <div class="form-group col-md-3">
                <label><i class="fas fa-tag"></i> Tipo Documento</label>
                <select id="tipo_documento" name="tipo_documento" class="form-control" required>
                  <option value="FACTURA">FACTURA</option>
                  <option value="BOLETA">BOLETA</option>
                  <option value="NOTA DE CRÉDITO">NOTA DE CRÉDITO</option>
                </select>
              </div>
              <div class="form-group col-md-2">
                <label><i class="fas fa-list-ol"></i> Serie</label>
                <input type="text" id="serie" name="serie" class="form-control" placeholder="F001" required>
              </div>
              <div class="form-group col-md-2">
                <label><i class="fas fa-sort-numeric-up"></i> Número</label>
                <input type="number" id="numero" name="numero" class="form-control" placeholder="000001" required>
              </div>
              <div class="form-group col-md-3">
                <label><i class="fas fa-calendar"></i> Fecha Emisión</label>
                <input type="date" id="fecha_emision" name="fecha_emision" class="form-control" required>
              </div>
              <div class="form-group col-md-2">
                <label><i class="fas fa-signal"></i> Estado SUNAT</label>
                <select id="estado_sunat" name="estado_sunat" class="form-control">
                  <option value="PENDIENTE">PENDIENTE</option>
                  <option value="ACEPTADO">ACEPTADO</option>
                  <option value="RECHAZADO">RECHAZADO</option>
                </select>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-4">
                <label><i class="fas fa-user"></i> Cliente</label>
                <select id="idcliente" name="idcliente" class="form-control" required></select>
              </div>
              <div class="form-group col-md-3">
                <label><i class="fas fa-credit-card"></i> Forma de Pago</label>
                <select id="idforma_pago" name="idforma_pago" class="form-control"></select>
              </div>
              <div class="form-group col-md-3">
                <label><i class="fas fa-user-cog"></i> Usuario</label>
                <select id="idusuario" name="idusuario" class="form-control" required></select>
              </div>
            </div>
          </div>

          <!-- Panel Totales -->
          <div class="col-md-3">
            <div class="card card-outline card-success">
              <div class="card-header bg-success">
                <h3 class="card-title text-white"><i class="fas fa-coins"></i> Totales</h3>
              </div>
              <div class="card-body">
                <div class="form-group">
                  <label>Subtotal</label>
                  <input type="number" step="0.01" id="subtotal" name="subtotal" class="form-control text-right" readonly value="0.00">
                </div>
                <div class="form-group">
                  <label>IGV (18%)</label>
                  <input type="number" step="0.01" id="igv" name="igv" class="form-control text-right" readonly value="0.00">
                </div>
                <div class="form-group">
                  <label><b>Total</b></label>
                  <input type="number" step="0.01" id="total" name="total" class="form-control text-right font-weight-bold" readonly value="0.00">
                </div>
                <button type="submit" class="btn btn-success btn-block btn-sm">
                  <i class="fas fa-save"></i> Registrar Documento
                </button>
              </div>
            </div>
          </div>
        </div>
        <hr>

        <!-- ================= DETALLE ================= -->
        <h5><i class="fas fa-boxes"></i> Detalle de Productos</h5>
        <table class="table table-sm table-bordered" id="tablaDetalle">
          <thead class="thead-light">
            <tr>
              <th>Artículo</th>
              <th style="width:10%">Cantidad</th>
              <th style="width:15%">Precio Unitario</th>
              <th style="width:15%">Subtotal</th>
              <th style="width:5%">Acción</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><select class="form-control" name="idarticulo[]"></select></td>
              <td><input type="number" name="cantidad[]" class="form-control text-right" step="0.01" value="1"></td>
              <td><input type="number" name="precio_unitario[]" class="form-control text-right" step="0.01" value="0.00"></td>
              <td><input type="number" name="subtotal[]" class="form-control text-right" readonly value="0.00"></td>
              <td class="text-center"><button type="button" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></button></td>
            </tr>
          </tbody>
        </table>

        <div class="text-right">
          <button type="button" id="btnAgregarFila" class="btn btn-outline-success btn-sm">
            <i class="fas fa-plus"></i> Agregar Producto
          </button>
        </div>

      </form>
    </div>
  </div>

  <!-- ================= LISTADO ================= -->
  <div class="card card-outline card-primary mt-3">
    <div class="card-header bg-primary">
      <h3 class="card-title text-white"><i class="fas fa-list"></i> Documentos Electrónicos Emitidos</h3>
    </div>
    <div class="card-body">
      <table id="tablaFacturas" class="table table-bordered table-hover">
        <thead class="thead-dark">
          <tr>
            <th>#</th>
            <th>Tipo</th>
            <th>Serie-Número</th>
            <th>Fecha</th>
            <th>Cliente</th>
            <th>Total</th>
            <th>Estado SUNAT</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>

</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('public/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
<?= $this->endSection() ?>