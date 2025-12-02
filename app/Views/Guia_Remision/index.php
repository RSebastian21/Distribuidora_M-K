<?= $this->extend('Dashboard/template'); ?>

<!-- TITLE -->
<?= $this->section('title') ?>
<title>Nueva Guía de Remisión</title>
<?= $this->endSection() ?>

<!-- STYLES -->
<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('public/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') ?>">
<?= $this->endSection() ?>

<!-- TITULO -->
<?= $this->section('titulo') ?>
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1><i class="fas fa-truck-moving"></i> &nbsp;Nueva Guía de Remisión</h1>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<!-- CONTENIDO -->
<?= $this->section('content') ?>
<section class="content">
    <div class="container-fluid">

        <!-- ================= DATOS GENERALES ================= -->
        <div class="card card-outline card-primary">
            <div class="card-header bg-primary">
                <h3 class="card-title text-white"><i class="fas fa-file-alt"></i> Datos Generales</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Datos Generales -->
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-3">
                                <label><i class="fas fa-solid fa-file"></i> Tipo Documento:</label>
                                <select class="form-control form-control-sm" name="numero" required>
                                    <option value=""> </option>
                                </select>

                            </div>
                            <div class="col-md-3">
                                <label><i class="fas fa-calendar-alt"></i> Fecha de Emisión:</label>
                                <input type="date" class="form-control form-control-sm" name="fecha_emision" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-md-3">
                                <label><i class="fas fa-calendar-check"></i> Inicio Traslado:</label>
                                <input type="date" class="form-control form-control-sm" name="fecha_iniciot" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-md-3">
                                <label><i class="fas fa-receipt"></i> Motivo:</label>
                                <select class="form-control form-control-sm" name="idmotivos">
                                    <?php if (!empty($motivos)): ?>
                                        <?php foreach ($motivos as $motivo): ?>
                                            <option value="<?= esc($motivo['idmotivos_traslado']) ?>"><?= esc($motivo['descripcion']) ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-8">
                                <label><i class="fas fa-truck"></i> Modalidad :</label>
                                <select class="form-control form-control-sm" name="idmodalidad">

                                    <option value="TRANSPORTE PUBLICO">TRANSPORTE PUBLICO</option>
                                    <option value="TRANSPORTE PRIVADO">TRANSPORTE PRIVADO</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label><i class="fas fa-weight-hanging"></i> Peso :</label>
                                <input type="number" name="peso" class="form-control form-control-sm" step="0.01" value="0.00" min="0.00" max="9999999999.99" requiredoninput="validarNumero(this); this.setCustomValidity('');" oninvalid="this.setCustomValidity('El peso debe ser un número válido')" onkeypress="return soloNumeros(event)" onfocus="this.select()" onpaste="return false">
                            </div>
                            <div class="col-md-2">
                                <label><i class="fas fa-boxes"></i> N° de Bultos:</label>
                                <input type="number" name="numero_bultos" class="form-control form-control-sm" value="0" min="0" max="9999999999" requiredoninput="validarNumero(this); this.setCustomValidity('');" oninvalid="this.setCustomValidity('El número de bultos debe ser un número válido')" onkeypress="return soloNumeros(event)" onfocus="this.select()" onpaste="return false">
                            </div>
                            <div class="col-md-6">
                                <label><i class="fas fa-user-tie"></i> Transportista:</label>
                                <div class="input-group">
                                    <input type="text" class="form-control form-control-sm" id="transportista" name="transportista" placeholder="Buscar transportista..." oninput="buscarTransportista(this.value)">
                                    <button class="btn btn-outline-secondary btn-sm" onclick="buscarTransportista(this.value)"><i class="fas fa-search"></i></button>
                                </div>
                                <div id="transportista-sugerencias" class="list-group mt-1 d-none"></div>
                            </div>
                            <div class="col-md-6">
                                <label><i class="fas fa-map-marker-alt"></i> Punto de Partida:</label>
                                <select class="form-control form-control-sm" name="punto_partida">
                                    <option value="">MZA. F LOTE. 11 URB. NUEVO SAN JUAN LAMBAYEQUE - CHICLAYO - POMALCA</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label><i class="fas fa-sticky-note"></i> Glosa :</label>
                                <input type="text" class="form-control form-control-sm" name="glosa" placeholder="Escriba una observación...">
                            </div>
                        </div>
                    </div>

                    <!-- Panel lateral Destinatario -->
                    <div class="col-md-4">
                        <div class="card card-outline card-info">
                            <div class="card-header bg-info">
                                <h3 class="card-title text-white"><i class="fas fa-user"></i> Datos Destinatario</h3>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label><i class="fas fa-user-tag"></i> Destinatario:</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control form-control-sm" id="destinatario" name="iddestinatario" placeholder="Ingrese 3 caracteres..." oninput="buscarDestinatario(this.value)">
                                        <button class="btn btn-outline-secondary btn-sm" onclick="buscarDestinatario()"><i class="fas fa-search"></i></button>
                                    </div>
                                    <div id="destinatario-sugerencias" class="list-group mt-1 d-none"></div>
                                </div>
                                <div class="form-group">
                                    <label><i class="fas fa-map-marker-alt"></i> Dirección Llegada:</label>
                                    <input type="text" class="form-control form-control-sm" id="direccion_destino" name="direccion_destino" placeholder="Ingrese un destinatario...">
                                    <div id="direccion-sugerencias" class="list-group mt-1 d-none"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- fin row -->
            </div>
        </div>

        <!-- ================= PRODUCTOS ================= -->
        <div class="card card-outline card-warning mt-3">
            <div class="card-header bg-warning">
                <h3 class="card-title text-white"><i class="fas fa-box-open"></i> Detalle de Productos</h3>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-5">
                        <label><i class="fas fa-search"></i> Producto:</label>
                        <div class="input-group">
                            <input type="text" class="form-control form-control-sm" name="articulo" placeholder="Buscar producto...">
                            <button class="btn btn-outline-primary btn-sm"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label><i class="fas fa-ruler"></i> U.M.:</label>
                        <input type="text" class="form-control form-control-sm" name="um" readonly>
                    </div>
                    <div class="col-md-2">
                        <label><i class="fas fa-sort-numeric-up"></i> Cantidad:</label>
                        <input type="number" class="form-control form-control-sm" name="cantidad">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button class="btn btn-success btn-sm w-100"><i class="fas fa-plus-circle"></i> Agregar</button>
                    </div>
                </div>

                <table id="tablaProductos" class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>Producto</th>
                            <th>U.M.</th>
                            <th>Cantidad</th>
                            <th>Lote</th>
                            <th>Vcto</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="6">No hay productos agregados</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ================= BOTONES ================= -->
        <div class="mt-3 mb-4 text-end">
            <button class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
            <a href="<?= base_url('guia_remision') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Cancelar</a>
        </div>

    </div>
</section>
<?= $this->endSection() ?>

<!-- SCRIPTS -->
<?= $this->section('scripts') ?>
<script src="<?= base_url('public/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script src="<?= base_url('public/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('public/dist/js/pages/mantguiaremision.js') ?>"></script>
<?= $this->endSection() ?>