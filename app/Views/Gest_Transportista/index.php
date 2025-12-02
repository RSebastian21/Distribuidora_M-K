<?= $this->extend('Dashboard/template'); ?>


<!------------------------------------- TITLE ------------------------------------->
<?= $this->section('title') ?>
<title>Gestión de Transportistas</title>
<?= $this->endSection() ?>


<!------------------------------------- STYLE ------------------------------------->
<?= $this->section('styles') ?>
<style>
    .custom-header {
        background-color: #000 !important;
        color: #fff !important;

    }

    /* Ajusta el alto de las cabeceras */
    #tablaTransportista th {
        line-height: 45px;
        vertical-align: middle;
    }

    /* Ajusta el alto de las filas de datos */
    #tablaTransportista td {
        line-height: 45px;
        vertical-align: middle;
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
                <h1><i class="fas fa-shipping-fast"></i> &nbsp;Gestión de Transportistas</h1>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<!------------------------------------- CONTENIDO ------------------------------------->
<?= $this->section('content') ?>
<section class="content">
    <!-- TRANSPORTISTA -->
    <div class="card card-success" style="border-radius: 15px; margin-bottom: 20px;">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-shipping-fast"></i>&nbsp; Transportista </h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-6">
                    <div class="form-group">
                        <label>Descripción</label>
                        <input type="text" class="form-control" placeholder="Descripción...">
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                        <label>Dirección</label>
                        <input type="text" class="form-control" placeholder="Dirección...">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-4">
                    <div class="form-group">
                        <label>RUC</label>
                        <input type="text" class="form-control" placeholder="RUC...">
                    </div>
                </div>
                <div class="col-sm-4">
                </div>
                <div class="col-sm-2">
                    <div class="form-group">
                        <br>
                        <button type="button" class="btn btn-block btn-success">
                            <i class="fas fa-plus"></i> &nbsp;Agregar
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
    <div class="card">

        <div class="row">
            <div class="col-12">
                <!-- <div class="card">SI SE ELEIMINA S EQUITA EL CUADRITO SOBRANDTE -->
                <div class="card-header">
                    <h3 class="card-title">Transportistas</h3>
                    <div class="card-tools">
                        <div class="btn-group">
                            <button type="button" class="btn btn-tool dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-wrench"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right" role="menu">
                                <a href="#" class="dropdown-item" onclick="abrirModal()">+ AGREGAR TRANSPORTISTA</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <table class="table table-bordered table-striped table-sm" id="tablaTransportista" name="tablaTransportista">
                        <thead class="custom-header">
                            <tr>
                                <th>DESCRIPCIÓN</th>
                                <th>RUC</th>
                                <th>DIRECCIÓN</th>
                                <th>ESTADO</th>
                                <th>ACCIONES</th>
                            </tr>
                        </thead>
                    </table>
                </div>
                <!-- /.card-body -->
                <!-- </div> -->
                <!-- /.card -->
            </div>
        </div>
    </div>

</section>



<!-- MODAL EDITAR TRANSPORTISTA -->
<div class="modal fade" id="modalEditarTransportista">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Editar Transportista</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formEditarTransportista">
                <div class="modal-body">
                    <input type="hidden" id="edit_idtransportista" name="idtransportista">
                    <div class="form-group">
                        <label>Descripción</label>
                        <input type="text" id="editar_descripcion" name="descripcion" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Dirección</label>
                        <input type="text" id="edit_direccion" name="direccion" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>RUC</label>
                        <input type="text" id="edit_ruc" name="ruc" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Estado</label>
                        <select id="edit_estado" name="estado" class="form-control">
                            <option value="ACTIVO">ACTIVO</option>
                            <option value="INACTIVO">INACTIVO</option>
                        </select>
                    </div>
                    <br>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>


<!------------------------------------- SCRIPT ------------------------------------->
<?= $this->section('scripts') ?>
<script src="<?= base_url('public/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') ?>"></script>

<script src="<?= base_url('public/dist/js/pages/manttransportista.js') ?>"></script>
<?= $this->endSection() ?>