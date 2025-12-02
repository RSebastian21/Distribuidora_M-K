$(document).ready(function () {
    inicializarDataTable();

    // ABRE EL MODAL Y CARGA LOS DATOS PARA PODER EDITARLOS
    $(document).on('click', '.editar', function () {
        var id = $(this).data('id');
        $.ajax({
            url: URL_PY + 'transportista/getTransportistaById/' + id,
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                $('#edit_idtransportista').val(data.idtransportista);
                $('#edit_descripcion').val(data.descripcion);
                $('#editar_descripcion').val(data.descripcion);
                $('#edit_direccion').val(data.direccion);
                $('#edit_ruc').val(data.ruc);
                $('#edit_estado').val(data.estado);
                $('#modalEditarTransportista').modal('show');
            }
        });
    });


    // GUARDAR CAMBIOS AL EDITAR
    $('#formEditarTransportista').on('submit', function (e) {
        e.preventDefault();

        // Obtener valores
        var descripcion = $('#editar_descripcion').val().trim();
        var direccion = $('#edit_direccion').val().trim();
        var ruc = $('#edit_ruc').val().trim();

        // Validaciones
        if (!descripcion || !direccion || !ruc) {
            Swal.fire('Campos vacíos', 'Todos los campos son obligatorios.', 'warning');
            return;
        }
        if (/\d/.test(descripcion)) {
            Swal.fire('Descripción inválido', 'La descripción no debe contener números.', 'warning');
            return;
        }
        if (!/^\d+$/.test(ruc)) {
            Swal.fire('RUC inválido', 'El RUC solo puede contener números.', 'warning');
            return;
        }

        // SI PASA LAS VALIDACIONES ENVIAR AJAX
        var datos = $(this).serialize();
        $.ajax({
            url: URL_PY + 'transportista/updateTransportista',
            type: 'POST',
            data: datos,
            dataType: 'json',
            success: function (resp) {
                if (resp.status === 'success') {
                    $('#modalEditarTransportista').modal('hide');
                    tablaTransportista.ajax.reload(null, false); //ACTUALIZA LA TABLA SIN CARGAR LA PAGINA
                    Swal.fire('¡Actualizado!', 'Los datos se guardaron correctamente.', 'success');
                } else {
                    Swal.fire('Error', 'No se pudo actualizar el Transportista.', 'error');
                }
            },
            error: function () {
                Swal.fire('Error', 'Ocurrió un error en el servidor.', 'error');
            }
        });
    });



    // FUNCION PARA GUARDAR NUEVO TRANSPORTISTA
    $('.btn-success').on('click', function () {
        // Obtener valores de los inputs
        var descripcion = $('.form-group input[placeholder="Descripción..."]').val().trim();
        var direccion = $('.form-group input[placeholder="Dirección..."]').val().trim();
        var ruc = $('.form-group input[placeholder="RUC..."]').val().trim();

        // Validaciones
        if (!descripcion || !direccion || !ruc) {
            Swal.fire('Campos vacíos', 'Todos los campos son obligatorios.', 'warning');
            return;
        }
        if (/\d/.test(descripcion)) {
            Swal.fire('Descripción inválido', 'La descripción no debe contener números.', 'warning');
            return;
        }
        if (!/^\d+$/.test(ruc)) {
            Swal.fire('RUC inválido', 'El RUC solo puede contener números.', 'warning');
            return;
        }

        // Enviar AJAX para guardar
        $.ajax({
            url: URL_PY + 'transportista/addTransportista',
            type: 'POST',
            data: {
                descripcion: descripcion,
                direccion: direccion,
                ruc: ruc,
                estado: 'ACTIVO'
            },
            dataType: 'json',
            success: function (resp) {
                if (resp.status === 'success') {
                    Swal.fire('¡Agregado!', 'El transportista fue registrado correctamente.', 'success');
                    tablaTransportista.ajax.reload(null, false); // Actualiza la tabla sin recargar
                    // Limpiar campos
                    $('.form-group input[placeholder="Descripción..."]').val('');
                    $('.form-group input[placeholder="Dirección..."]').val('');
                    $('.form-group input[placeholder="RUC..."]').val('');
                } else {
                    Swal.fire('Error', 'No se pudo registrar el transportista.', 'error');
                }
            },
            error: function () {
                Swal.fire('Error', 'Ocurrió un error en el servidor.', 'error');
            }
        });
    });

    // BOTON PARA LIMPIAR LOS CAMPOS
    $('.btn-danger').on('click', function () {
        $('.form-group input[placeholder="Descripción..."]').val('');
        $('.form-group input[placeholder="Dirección..."]').val('');
        $('.form-group input[placeholder="RUC..."]').val('');
    });
});



function inicializarDataTable() {
    const url = URL_PY + 'transportista/getTransportista';
    tablaTransportista = $('#tablaTransportista').DataTable({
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
            { "data": "descripcion", "width": "35%" },
            { "data": "ruc", "width": "20%" },
            { "data": "direccion", "width": "25%" },
            {
                "data": "estado",
                "width": "10%",
                "render": function (data) {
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
                "render": function (data, type, row) {
                    return `
                        <div class="btn-group">
                            <button type="button" data-id="${row.idtransportista}" class="btn btn-warning btn-sm editar" title="Editar Trans...">
                                <i class="fas fa-pencil-alt"></i>EDITAR
                            </button>
                        </div>`;
                }
            }
        ],

        "createdRow": function (row, data, dataIndex) {
            if (data.estado === 'INACTIVO') {
                $(row).find('td:not(:last-child)').addClass('text-danger');
            }
        }
    });
}