<?= $this->extend('Dashboard/template'); ?>

<!------------------------------------- TITLE ------------------------------------->
<?= $this->section('title') ?>
<title>Gestión de Ejercicios</title>
<?= $this->endSection() ?>


<!------------------------------------- STYLES ------------------------------------->
<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') ?>">
<?= $this->endSection() ?>


<!------------------------------------- TÍTULO ------------------------------------->
<?= $this->section('titulo') ?>
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1><i class="fas fa-calendar"></i> &nbsp;Gestión de Ejercicios</h1>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>


<!------------------------------------- CONTENIDO ------------------------------------->
<?= $this->section('content') ?>
<section class="content">

    <!-- ==================== FORMULARIO DE REGISTRO ==================== -->
    <div class="card card-primary" style="border-radius: 15px; margin-bottom: 20px;">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-plus-circle"></i> &nbsp;Registrar / Editar Ejercicio</h3>
        </div>

        <div class="card-body">
            <form id="formEjercicio">
                <div class="row">
                    <div class="form-group col-sm-6">
                        <label><i class="fas fa-file-alt"></i> Descripción</label>
                        <input type="text" id="descripcion" name="descripcion" class="form-control" placeholder="Ejm: Ejercicio Fiscal 2025">
                    </div>

                    <div class="form-group col-sm-3">
                        <label><i class="fas fa-calendar-day"></i> Fecha Inicio</label>
                        <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control">
                    </div>

                    <div class="form-group col-sm-3">
                        <label><i class="fas fa-calendar-check"></i> Fecha Fin</label>
                        <input type="date" id="fecha_fin" name="fecha_fin" class="form-control">
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-sm-3">
                        <label><i class="fas fa-toggle-on"></i> Estado</label>
                        <select id="estado" name="estado" class="custom-select">
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                </div>

                <!-- BOTONES -->
                <div class="row mt-4">
                    <div class="col-sm-4">
                        <button type="submit" class="btn btn-block btn-primary">
                            <i class="fas fa-save"></i> &nbsp;Guardar
                        </button>
                    </div>
                    <div class="col-sm-4">
                        <button type="reset" class="btn btn-block btn-warning">
                            <i class="fas fa-eraser"></i> &nbsp;Limpiar
                        </button>
                    </div>
                    <div class="col-sm-4">
                        <button type="button" class="btn btn-block btn-danger">
                            <i class="fas fa-times"></i> &nbsp;Cancelar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== LISTADO DE EJERCICIOS ==================== -->
    <div class="card card-success" style="border-radius: 15px;">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-list"></i> &nbsp;Listado de Ejercicios</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="tablaEjercicios" class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Descripción</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Datos dinámicos -->
                    </tbody>
                </table>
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