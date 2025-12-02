<?= $this->extend('Dashboard/template'); ?>

<!------------------------------------- TITLE ------------------------------------->
<?= $this->section('title') ?>
<title>Nueva Acta de Aseguramiento</title>
<?= $this->endSection() ?>


<!------------------------------------- STYLES ------------------------------------->
<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') ?>">

<style>
    .section-title {
        padding: 8px 15px;
        color: white;
        font-weight: bold;
        margin-bottom: 15px;
        border-radius: 5px 5px 0 0;
    }
    .bg-green { background-color: #28a745; }
    table thead th { font-weight: bold; text-align: center; }

</style>
<?= $this->endSection() ?>


<!------------------------------------- TITULO ------------------------------------->
<?= $this->section('titulo') ?>
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1><i class="fas fa-file-medical-alt"></i> &nbsp;Nueva Acta de Aseguramiento</h1>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>


<!------------------------------------- CONTENIDO ------------------------------------->
<?= $this->section('content') ?>
<section class="content">
    <div class="container-fluid">

        <!-- ================= DATOS GENERALES ================= -->
        <div class="card">
            <div class="section-title bg-blue"><i class="fas fa-info-circle"></i> Datos Generales</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <label>Fecha:</label>
                        <input type="date" class="form-control" name="fecha">
                    </div>
                    <div class="col-md-3">
                        <label>Almacén:</label>
                        <select class="form-control" name="idalmacen">
                            <option value="">Seleccione...</option>
                            <option value="1">Principal</option>
                            <option value="2">Secundario</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Tipo:</label>
                        <select class="form-control" name="tipo">
                            <option value="">Seleccione...</option>
                            <option value="Ingreso">Ingreso</option>
                            <option value="Salida">Salida</option>
                            <option value="Devolución">Devolución</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Guía de Remisión:</label>
                        <input type="text" class="form-control" name="guia_remision">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-3">
                        <label>N° Factura:</label>
                        <input type="text" class="form-control" name="factura">
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= DATOS DEL PRODUCTO ================= -->
        <div class="card">
            <div class="section-title bg-green"><i class="fas fa-capsules"></i> Datos del Producto</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <label>Artículo:</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="idarticulos" placeholder="Buscar artículo...">
                            <button class="btn btn-outline-secondary"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label>Concentración:</label>
                        <input type="text" class="form-control" name="concentracion">
                    </div>
                    <div class="col-md-3">
                        <label>Forma de Presentación:</label>
                        <input type="text" class="form-control" name="forma_presentacion">
                    </div>
                    <div class="col-md-3">
                        <label>Registro Sanitario:</label>
                        <input type="text" class="form-control" name="rsanitario">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-3">
                        <label>Lote:</label>
                        <input type="text" class="form-control" name="lote">
                    </div>
                    <div class="col-md-3">
                        <label>Vencimiento:</label>
                        <input type="date" class="form-control" name="vcto">
                    </div>
                    <div class="col-md-3">
                        <label>Cantidad Solicitada:</label>
                        <input type="number" class="form-control" name="csolicitada">
                    </div>
                    <div class="col-md-3">
                        <label>Cantidad Recibida:</label>
                        <input type="number" class="form-control" name="cantrecibida">
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= CONDICIONES DE RECEPCIÓN ================= -->
        <div class="card">
            <div class="section-title bg-yellow"><i class="fas fa-thermometer-half"></i> Condiciones de Recepción</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <label>Temperatura (°C):</label>
                        <input type="text" class="form-control" name="temperatura">
                    </div>
                    <div class="col-md-4">
                        <label>Condiciones:</label>
                        <input type="text" class="form-control" name="condiciones" placeholder="Ej: En buen estado, sellado...">
                    </div>
                    <div class="col-md-5">
                        <label>Entregado Por:</label>
                        <input type="text" class="form-control" name="entregado_por">
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= EVALUACIÓN Y OBSERVACIONES ================= -->
        <div class="card">
            <div class="section-title bg-purple"><i class="fas fa-clipboard-check"></i> Evaluación y Observaciones</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <label>Categoría Muestreada:</label>
                        <input type="text" class="form-control" name="catmuestreada">
                    </div>
                    <div class="col-md-4">
                        <label>Conclusión:</label>
                        <select class="form-control" name="conclusion">
                            <option value="">Seleccione...</option>
                            <option value="Conforme">Conforme</option>
                            <option value="No Conforme">No Conforme</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>Tipo de Evaluación:</label>
                        <select class="form-control" name="tipo_eval">
                            <option value="">Seleccione...</option>
                            <option value="Visual">Visual</option>
                            <option value="Documental">Documental</option>
                            <option value="Ambos">Ambos</option>
                        </select>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-4">
                        <label>Envase Mediato:</label>
                        <input type="text" class="form-control" name="envase_mediato">
                    </div>
                    <div class="col-md-4">
                        <label>Envase Inmediato:</label>
                        <input type="text" class="form-control" name="envase_inmediato">
                    </div>
                    <div class="col-md-4">
                        <label>Observaciones:</label>
                        <input type="text" class="form-control" name="observaciones">
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= BOTONES ================= -->
        <div class="mt-3 mb-4 text-end">
            <button class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
            <a href="<?= base_url('acta_aseguramiento') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Cancelar</a>
        </div>

        <!-- ================= LISTADO DE ACTAS ================= -->
        <div class="card">
            <div class="section-title bg-gray"><i class="fas fa-clipboard-list"></i> Listado de Actas Registradas</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tablaActas" class="table table-bordered table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>Fecha</th>
                                <th>Almacén</th>
                                <th>Artículo</th>
                                <th>Lote</th>
                                <th>Vcto</th>
                                <th>Conclusión</th>
                                <th>Tipo</th>
                                <th style="width:120px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($actas)): ?>
                                <?php foreach ($actas as $acta): ?>
                                    <tr>
                                        <td><?= esc($acta['idacta_aseguramiento']) ?></td>
                                        <td><?= esc($acta['fecha']) ?></td>
                                        <td><?= esc($acta['almacen_nombre']) ?></td>
                                        <td><?= esc($acta['articulo_nombre']) ?></td>
                                        <td><?= esc($acta['lote']) ?></td>
                                        <td><?= esc($acta['vcto']) ?></td>
                                        <td><?= esc($acta['conclusion']) ?></td>
                                        <td><?= esc($acta['tipo']) ?></td>
                                        <td class="text-center">
                                            <a href="#" class="btn btn-info btn-sm" title="Ver"><i class="fas fa-eye"></i></a>
                                            <a href="#" class="btn btn-warning btn-sm" title="Editar"><i class="fas fa-edit"></i></a>
                                            <button class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center">No hay actas registradas</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</section>
<?= $this->endSection() ?>


<!------------------------------------- SCRIPTS ------------------------------------->
<?= $this->section('scripts') ?>
<script src="<?= base_url('public/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') ?>"></script>

<?= $this->endSection() ?>
