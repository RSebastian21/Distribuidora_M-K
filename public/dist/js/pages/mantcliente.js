$(document).ready(function () {
    inicializarDataTable();


    // ABRE EL MODAL Y CARGA LOS DATOS PARA PODER EDITARLOS
    $(document).on('click', '.editar', function () {
        var id = $(this).data('id');
        $.ajax({
            url: URL_PY + 'cliente/getClienteById/' + id,
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                $('#edit_idcliente').val(data.idcliente);
                $('#edit_nombre').val(data.nombre);
                $('#edit_documento').val(data.documento);
                $('#edit_direccion').val(data.direccion);
                $('#edit_idzona').val(data.idzona);
                $('#edit_tipocli').val(data.tipocli);
                $('#edit_lineacredito').val(data.lineacredito);
                $('#edit_idforma_pago').val(data.idforma_pago);
                $('#edit_estado').val(data.estado);
                $('#modalEditarCliente').modal('show');
            }
        });
    });



    // GUARDAR CAMBIOS AL EDITAR
    $('#formEditarCliente').on('submit', function (e) {
        e.preventDefault();

        // Obtener valores
        var nombre = $('#edit_nombre').val().trim();
        var documento = $('#edit_documento').val().trim();
        var direccion = $('#edit_direccion').val().trim();
        var idzona = $('#edit_idzona').val().trim();
        var tipocli = $('#edit_tipocli').val().trim();
        var lineacredito = $('#edit_lineacredito').val().trim();
        var idforma_pago = $('#edit_idforma_pago').val().trim();

        // SI PASA LAS VALIDACIONES ENVIAR 
        if (!nombre || !documento || !direccion || !idzona || !tipocli || !lineacredito || !idforma_pago) {
            Swal.fire('Campos vacíos', 'Todos los campos son obligatorios.', 'warning');
            return;
        }
        if (/\d/.test(nombre)) {
            Swal.fire('Nombre inválido', 'El nombre no debe contener números.', 'warning');
            return;
        }
        if (!/^\d+$/.test(documento)) {
            Swal.fire('Documento inválido', 'El Documento solo puede contener números.', 'warning');
            return;
        }

        // SI PASA LAS VALIDACIONES ENVIAR AJAX
        var datos = $(this).serialize();
        $.ajax({
            url: URL_PY + 'cliente/updateCliente',
            type: 'POST',
            data: datos,
            dataType: 'json',
            success: function (resp) {
                if (resp.status === 'success') {
                    $('#modalEditarCliente').modal('hide');
                    tablaCliente.ajax.reload(null, false); //ACTUALIZA LA TABLA SIN CARGAR LA PAGINA
                    Swal.fire('¡Actualizado!', 'Los datos se guardaron correctamente.', 'success');
                } else {
                    Swal.fire('Error', 'No se pudo actualizar el Cliente.', 'error');
                }
            },
            error: function () {
                Swal.fire('Error', 'Ocurrió un error en el servidor.', 'error');
            }
        });
    });


    // FUNCION PARA GUARDAR NUEVO CLIENTE
    $('.btn-success').on('click', function () {

        // Obtener valores de los inputs
        var nombre = $('#nuevo_nombre').val().trim();
        var documento = $('#nuevo_documento').val().trim();
        var direccion = $('#nuevo_direccion').val().trim();
        var idzona = $('#nuevo_idzona').val(); 
        var tipocli = $('#nuevo_tipocliente').val();
        var lineacredito = $('#nuevo_lineacredito').val().trim();
        var idforma_pago = $('#nuevo_forma_pago').val() // select

        // Validaciones
        if (!nombre || !documento || !direccion || !idzona || !tipocli || !lineacredito || !idforma_pago) {
            Swal.fire('Campos vacíos', 'Todos los campos son obligatorios.', 'warning');
            return;
        }
        if (/\d/.test(nombre)) {
            Swal.fire('Nombre inválido', 'El nombre no debe contener números.', 'warning');
            return;
        }
        if (!/^\d+$/.test(documento)) {
            Swal.fire('Documento inválido', 'El Documento solo puede contener números.', 'warning');
            return;
        }

        // Enviar AJAX para guardar
        $.ajax({
            url: URL_PY + 'cliente/addCliente',
            type: 'POST',
            data: {
                nombre: nombre,
                documento: documento,
                direccion: direccion,
                idzona: idzona,
                tipocli: tipocli,
                lineacredito: lineacredito,
                idforma_pago: idforma_pago,
                estado: 'ACTIVO'

            },
            dataType: 'json',
            success: function (resp) {
                if (resp.status === 'success') {
                    Swal.fire('¡Agregado!', 'El Cliente fue registrado correctamente.', 'success');
                    tablaCliente.ajax.reload(null, false); // Actualiza la tabla sin recargar
                    // Limpiar campos
                    $('#nuevo_nombre').val('');
                    $('#nuevo_documento').val('');
                    $('#nuevo_direccion').val('');
                    $('#nuevo_idzona').val('');
                    $('#nuevo_tipocliente').val('');
                    $('#nuevo_lineacredito').val('');
                    $('#nuevo_forma_pago').val(''); //al select no se le pone ''
                } else {
                    Swal.fire('Error', 'No se pudo registrar el Cliente.', 'error');
                }
            },
            error: function () {
                Swal.fire('Error', 'Ocurrió un error en el servidor.', 'error');
            }
        });
    });

    // BOTON PARA LIMPIAR LOS CAMPOS
    $('.btn-danger').on('click', function () {
        $('#nuevo_nombre').val('');
        $('#nuevo_documento').val('');
        $('#nuevo_direccion').val('');
        $('#nuevo_idzona').val('');
        $('#nuevo_tipocliente').val('');
        $('#nuevo_lineacredito').val('');
        $('#nuevo_forma_pago').val('');
    });

});

function inicializarDataTable() {
    const url = URL_PY + 'cliente/getCliente';
    tablaCliente = $('#tablaCliente').DataTable({
        "destroy": true,
        "language": Español,
        "lengthChange": true,
        "autoWidth": false,
        "responsive": true,
        "order": [[1, "asc"]],
        "ajax": {
            'method': 'GET',
            'url': url,
            'dataSrc': 'data'
        },
        "columns": [
            { "data": "nombre", "width": "25%" },
            { "data": "documento", "width": "10%" },
            { "data": "direccion", "width": "25%" },
            { "data": "idzona", "width": "10%" },
            { "data": "tipocli", "width": "5%" },
            { "data": "lineacredito", "width": "10%" },
            { "data": "idforma_pago", "width": "10%" },
            {
                "data": "estado",
                "width": "10%",
                render: function (data) {
                    if (data === 'ACTIVO') {
                        return '<span class="text-success font-weight-bold">ACTIVO</span>';
                    } else if (data === 'INACTIVO') {
                        return '<span class="text-danger font-weight-bold">INACTIVO</span>';
                    }
                    return data;
                }
            },
            {
                "data": null,
                "orderable": false,
                "width": "10%",
                render: function (data, type, row) {
                    return `
                        <div class="btn-group">
                            <button type="button" data-id="${row.idcliente}" class="btn btn-warning btn-sm editar" title="Editar Cliente">
                                <i class="fas fa-pencil-alt"></i> EDITAR
                            </button>
                        </div>`;
                }
            }
        ],
        "columnDefs": [
            { "className": "text-center align-middle", "targets": "_all" }
        ],
        createdRow: function (row, data) {
            if (data.estado === 'INACTIVO') {
                $(row).find('td:not(:last-child)').addClass('text-danger');
            }
        }
    });
}
