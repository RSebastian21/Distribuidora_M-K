<?= $this->extend('Dashboard/template'); ?>

<!------------------------------------- TITLE ------------------------------------->
<?= $this->section('title') ?>
<title>Gestión de Proveedores</title>
<?= $this->endSection() ?>


<!------------------------------------- STYLES ------------------------------------->
<?= $this->section('styles'); ?>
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
                <h1><i class="fas fa-truck"></i> &nbsp;Gestión de Proveedores</h1>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>


<!------------------------------------- CONTENIDO ------------------------------------->
<?= $this->section('content') ?>
<section class="content">

    <!-- ================= FORMULARIO DE PROVEEDORES ================= -->
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-plus-circle"></i> Registrar / Editar Proveedor</h3>
        </div>
        <div class="card-body">

            <div class="row">
                <div class="col-md-5">
                    <label><i class="fas fa-user-tie"></i> Descripcion:</label>
                    <input type="text" id="descripcion" name="descripcion" class="form-control" placeholder="Descripcion">
                </div>

                <div class="col-md-3">
                    <label><i class="fas fa-id-card"></i> RUC:</label>
                    <input type="text" id="ruc" name="ruc" class="form-control" placeholder="Ingrese RUC">
                </div>

                <div class="col-md-4">
                    <label><i class="fas fa-map-marker-alt"></i> Dirección:</label>
                    <input type="text" id="direccion" name="direccion" class="form-control" placeholder="Dirección del proveedor">
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-4">
                    <label><i class="fas fa-phone"></i> Teléfono:</label>
                    <input type="text" id="telefono" name="telefono" class="form-control" placeholder="Teléfono o celular">
                </div>

                <div class="col-md-2">
                    <label><i class="fas fa-toggle-on"></i> Estado:</label>
                    <select id="estado" name="estado" class="form-control">
                        <option value="1">Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <br>
                        <button type="submit" class="btn btn-block btn-success">
                            <i class="fas fa-save"></i> &nbsp;Agregar Proveedor
                        </button>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <br>
                        <button type="reset" class="btn btn-block btn-danger">
                            <i class="fas fa-eraser"></i> &nbsp;Limpiar Campos
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= LISTADO DE PROVEEDORES ================= -->
    <div class="card card-primary mt-3">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-list"></i> Listado de Proveedores</h3>
        </div>
        <div class="card-body">
            <table id="tablaProveedores" class="table table-bordered table-striped text-center">
                <thead class="thead-dark">
                    <tr>
                        <th>Descripcion</th>
                        <th>RUC</th>
                        <th>Dirección</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

</section>

<!-- ================= MODAL EDITAR PROVEEDOR ================= -->
<div class="modal fade" id="modalEditarProveedor" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-edit"></i> Editar Proveedor</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form id="formEditarProveedor">
                <div class="modal-body">
                    <input type="hidden" id="edit_idproveedor" name="idproveedor">

                    <div class="row">
                        <div class="col-md-8">
                            <label><i class="fas fa-user-tie"></i> Descripcion:</label>
                            <input type="text" id="edit_descripcion" name="descripcion" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label><i class="fas fa-id-card"></i> RUC:</label>
                            <input type="text" id="edit_ruc" name="ruc" class="form-control">
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label><i class="fas fa-map-marker-alt"></i> Dirección:</label>
                            <input type="text" id="edit_direccion" name="direccion" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label><i class="fas fa-phone"></i> Teléfono:</label>
                            <input type="text" id="edit_telefono" name="telefono" class="form-control">
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-4">
                            <label><i class="fas fa-toggle-on"></i> Estado:</label>
                            <select id="edit_estado" name="estado" class="form-control">
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Cerrar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                </div>
            </form>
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