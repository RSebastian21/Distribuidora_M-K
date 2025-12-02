<?= $this->extend('Dashboard/template'); ?>

<!------------------------------------- TITLE ------------------------------------->
<?= $this->section('title') ?>
<title>Pedidos</title>
<?= $this->endSection() ?>

<!------------------------------------- STYLE ------------------------------------->
<?= $this->section('styles') ?>
<style>
  .custom-header th {
    background-color: #000 !important;
    color: #fff !important;
  }
</style>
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
        <h1><i class="fas fa-clipboard-list"></i> &nbsp;Pedidos </h1>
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

      <!-- DETALLE DEL PEDIDO -->
      <div class="card card-warning" style="border-radius: 15px; margin-bottom: 20px;">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-file-alt"></i> &nbsp; Detalle del Pedido</h3>
        </div>
        <div class="card-body">
          <form>
            <div class="row">
              <div class="form-group col-sm-6">
                <label>Número Pedido</label>
                <input type="text" class="form-control" placeholder="Número Pedido...." value="0001-00001234"
                  disabled>
              </div>
              <div class="form-group col-sm-6">
                <label>Código Pedido</label>
                <input type="text" class="form-control" placeholder="Código Pedido...." value="P-0001" disabled>
              </div>
            </div>
            <div class="row">
              <div class="col-sm-4">
                <div class="form-group">
                  <label>Forma Pago</label>
                  <select id="formaPago" class="custom-select">
                    <option value="cash">Efectivo</option>
                    <option value="card">Tarjeta</option>
                    <option value="transfer">Transferencia</option>
                  </select>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="form-group">
                  <label>Moneda</label>
                  <select id="moneda" class="custom-select">
                    <option value="PEN">SOLES</option>
                    <option value="USD">DOLARES</option>
                    <option value="EUR">EUROS</option>
                  </select>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="form-group">
                  <label>Tipo Cambio</label>
                  <select id="tipoCambio" class="custom-select" disabled>
                    <option value="1">1</option>
                    <option value="3.60">3.60</option>
                    <option value="4.10">4.10</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="form-group col-sm-4">
                <label>Fecha Emisión</label>
                <input type="date" class="form-control" id="datemask" name="datemask" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>">
              </div>
              <div class="form-group col-sm-4">
                <label>Vendedor</label>
                <input type="text" class="form-control" placeholder="Nombre Vendedor...." value="Arturi"
                  disabled>
              </div>
              <div class="form-group col-sm-4">
                <label>Impuestos</label>
                <input type="text" class="form-control" placeholder="Impuestos...." value="18%" disabled>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- CLIENTE -->
      <div class="card card-info" style="border-radius: 15px; margin-bottom: 20px;">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-id-card"></i>&nbsp; Cliente</h3>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="form-group col-sm-7">
              <label>Nombre</label>
              <input type="text" class="form-control" placeholder="Nombre Cliente....">
            </div>
            <div class="form-group col-sm-5">
              <label>Documento</label>
              <input type="text" class="form-control" placeholder="Documento Cliente....">
            </div>
          </div>
        </div>
      </div>

      <!-- PRODUCTO -->
      <div class="card card-success" style="border-radius: 15px; margin-bottom: 20px;">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-box-open"></i>&nbsp; Producto</h3>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-sm-6">
              <div class="form-group">
                <label>Descripción</label>
                <input type="text" class="form-control" placeholder="Descripción del producto...">
              </div>
            </div>
            <div class="col-sm-3">
              <div class="form-group">
                <label>Cantidad</label>
                <input type="text" class="form-control" placeholder="Cant ...">
              </div>
            </div>
            <div class="col-sm-3">
              <div class="form-group">
                <label>Umed.</label>
                <input type="text" class="form-control" placeholder="Umed." disabled>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-sm-4">
              <div class="form-group">
                <label>Precio</label>
                <input type="text" class="form-control" placeholder="Prec...">
              </div>
            </div>
            <div class="col-sm-4">
              <div class="form-group">
                <label>Periodo</label>
                <input type="text" class="form-control" placeholder="Per...">
              </div>
            </div>
            <div class="col-sm-2">
              <div class="form-group">
                <br>
                <button type="button" class="btn btn-block btn-success">
                  <i class="fas fa-box-open"></i> &nbsp;Agregar
                </button>
              </div>
            </div>
            <div class="col-sm-2">
              <div class="form-group">
                <br>
                <button type="button" class="btn btn-block btn-danger">
                  <i class="fas fa-eraser"></i> &nbsp;Limpiar
                </button>
              </div>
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
