<?= $this->extend('Dashboard/template'); ?>

<?= $this->section('title') ?>
<title>Gestión de Clientes</title>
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
      <div class="col-sm-6">
        <h1><i class="fas fa-users"></i> Gestión de Clientes</h1>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="content">

  <!-- FORMULARIO VISIBLE (Agregar Cliente) -->
  <div class="card card-success card-outline">
    <div class="card-header bg-success">
      <h3 class="card-title text-white"><i class="fas fa-user-plus"></i> Registrar Nuevo Cliente</h3>
    </div>
    <div class="card-body">
      <form id="formNuevoCliente">
        <div class="form-row">
          <div class="form-group col-md-4">
            <label><i class="fas fa-user"></i> Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre completo">
          </div>
          <div class="form-group col-md-3">
            <label><i class="fas fa-id-card"></i> Documento</label>
            <input type="text" class="form-control" id="documento" name="documento" placeholder="DNI / RUC">
          </div>
          <div class="form-group col-md-5">
            <label><i class="fas fa-map-marker-alt"></i> Dirección</label>
            <input type="text" class="form-control" id="direccion" name="direccion" placeholder="Dirección del cliente">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-md-3">
            <label><i class="fas fa-credit-card"></i> Forma de Pago</label>
            <select id="idforma_pago" name="idforma_pago" class="form-control"></select>
          </div>
          <div class="form-group col-md-3">
            <label><i class="fas fa-map"></i> Zona</label>
            <select id="idzona" name="idzona" class="form-control"></select>
          </div>
          <div class="form-group col-md-3">
            <label><i class="fas fa-dollar-sign"></i> Línea de crédito</label>
            <input type="number" step="0.01" id="lineacredito" name="lineacredito" class="form-control" value="0.00">
          </div>
          <div class="form-group col-md-3">
            <label><i class="fas fa-user-tag"></i> Tipo de Cliente</label>
            <select id="tipocli" name="tipocli" class="form-control"></select>
          </div>
        </div>

        <div class="text-right">
          <button type="button" id="btnAgregarCliente" class="btn btn-success btn-sm">
            <i class="fas fa-save"></i> Agregar
          </button>
          <button type="button" id="btnLimpiar" class="btn btn-secondary btn-sm">
            <i class="fas fa-eraser"></i> Limpiar
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- TABLA -->
  <div class="card card-outline card-primary">
    <div class="card-header bg-primary">
      <h3 class="card-title text-white"><i class="fas fa-table"></i> Listado de Clientes</h3>
    </div>
    <div class="card-body">
      <table id="tablaCliente" class="table table-bordered table-hover">
        <thead class="thead-dark">
          <tr>
            <th><i class="fas fa-user"></i> Nombre</th>
            <th><i class="fas fa-id-card"></i> Documento</th>
            <th><i class="fas fa-map-marker-alt"></i> Dirección</th>
            <th><i class="fas fa-credit-card"></i> Forma Pago</th>
            <th><i class="fas fa-map"></i> Zona</th>
            <th><i class="fas fa-dollar-sign"></i> Línea Crédito</th>
            <th><i class="fas fa-user-tag"></i> Tipo</th>
            <th><i class="fas fa-toggle-on"></i> Estado</th>
            <th><i class="fas fa-cogs"></i> Acciones</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>

</section>

<!-- MODAL EDITAR -->
<div class="modal fade" id="modalEditarCliente" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content border-top border-primary">
      <form id="formEditarCliente">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title"><i class="fas fa-user-edit"></i> Editar Cliente</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>

        <div class="modal-body">
          <input type="hidden" id="edit_idcliente" name="idcliente">

          <div class="form-row">
            <div class="form-group col-md-6">
              <label><i class="fas fa-user"></i> Nombre</label>
              <input type="text" id="editar_nombre" name="nombre" class="form-control">
            </div>
            <div class="form-group col-md-6">
              <label><i class="fas fa-id-card"></i> Documento</label>
              <input type="text" id="edit_documento" name="documento" class="form-control">
            </div>
          </div>

          <div class="form-row">
            <div class="form-group col-md-6">
              <label><i class="fas fa-map-marker-alt"></i> Dirección</label>
              <input type="text" id="edit_direccion" name="direccion" class="form-control">
            </div>
            <div class="form-group col-md-6">
              <label><i class="fas fa-dollar-sign"></i> Línea de crédito</label>
              <input type="number" step="0.01" id="edit_lineacredito" name="lineacredito" class="form-control">
            </div>
          </div>

          <div class="form-row">
            <div class="form-group col-md-4">
              <label><i class="fas fa-credit-card"></i> Forma de Pago</label>
              <select id="edit_idforma_pago" name="idforma_pago" class="form-control"></select>
            </div>
            <div class="form-group col-md-4">
              <label><i class="fas fa-map"></i> Zona</label>
              <select id="edit_idzona" name="idzona" class="form-control"></select>
            </div>
            <div class="form-group col-md-4">
              <label><i class="fas fa-user-tag"></i> Tipo cliente</label>
              <select id="edit_tipocli" name="tipocli" class="form-control"></select>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group col-md-4">
              <label><i class="fas fa-toggle-on"></i> Estado</label>
              <select id="edit_estado" name="estado" class="form-control">
                <option value="ACTIVO" class="text-success">ACTIVO</option>
                <option value="INACTIVO" class="text-danger">INACTIVO</option>
              </select>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
            <i class="fas fa-times"></i> Cerrar
          </button>
          <button type="submit" class="btn btn-primary btn-sm">
            <i class="fas fa-save"></i> Guardar cambios
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('public/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script src="<?= base_url('public/dist/js/pages/mantcliente.js') ?>"></script>
<?= $this->endSection() ?>
