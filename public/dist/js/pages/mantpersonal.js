// JavaScript para gestionar el personal OSEA PARA CARGAR LOS DATOS EN EL DATATABLE
$(document).ready(function () {
   inicializarDataTable();

    // ABRE EL MODAL Y CARGA LOS DATOS PARA PODER EDITARLOS
    $(document).on('click', '.editar', function () {
        var id = $(this).data('id');
        $.ajax({
            url: URL_PY + 'personal/getPersonalById/' + id,
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                $('#edit_idpersonal').val(data.idpersonal);
                $('#edit_nombre').val(data.nombre);
                $('#edit_documento_identidad').val(data.documento_identidad);
                $('#edit_telefono').val(data.telefono);
                $('#edit_email').val(data.email);
                $('#edit_estado').val(data.estado);
                $('#modalEditarPersonal').modal('show');
            }
        });
    });

    // Guardar cambios al editar
    $('#formEditarPersonal').on('submit', function (e) {
        e.preventDefault();

        // Obtener valores
        var nombre = $('#edit_nombre').val().trim();
        var documento = $('#edit_documento_identidad').val().trim();
        var telefono = $('#edit_telefono').val().trim();
        var email = $('#edit_email').val().trim();

        // Validaciones
        if (!nombre || !documento || !telefono || !email) {
            Swal.fire('Campos vacíos', 'Todos los campos son obligatorios.', 'warning');
            return;
        }
        if (/\d/.test(nombre)) {
            Swal.fire('Nombre inválido', 'El nombre no debe contener números.', 'warning');
            return;
        }
        if (!/^[\d+-]+$/.test(telefono)) {
            Swal.fire('Teléfono inválido', 'El teléfono solo puede contener números, + y guiones.', 'warning');
            return;
        }

        // Si pasa las validaciones, enviar AJAX
        var datos = $(this).serialize();
        $.ajax({
            url: URL_PY + 'personal/updatePersonal',
            type: 'POST',
            data: datos,
            dataType: 'json',
            success: function (resp) {
                if (resp.status === 'success') {
                    $('#modalEditarPersonal').modal('hide');
                    tablaPersonal.ajax.reload(null, false); //ACTUALIZA LA TABLA SIN CARGAR LA PAGINA
                    Swal.fire('¡Actualizado!', 'Los datos se guardaron correctamente.', 'success');
                } else {
                    Swal.fire('Error', 'No se pudo actualizar el personal.', 'error');
                }
            },
            error: function () {
                Swal.fire('Error', 'Ocurrió un error en el servidor.', 'error');
            }
        });
    });

    // FUNCION PARA GUARDAR NUEVO PERSONAL
    $('.btn-success').on('click', function () {
        // Obtener valores de los inputs
        var nombre = $('.form-group input[placeholder="Nombre del personal..."]').val().trim();
        var email = $('.form-group input[placeholder="Email..."]').val().trim();
        var documento = $('.form-group input[placeholder="Doc. personal..."]').val().trim();
        var telefono = $('.form-group input[placeholder="Tel."]').val().trim();
        var fecha_nac = $('.form-group input[type="date"]').val();

        // Validaciones
        if (!nombre || !email || !documento || !telefono || !fecha_nac) {
            Swal.fire('Campos vacíos', 'Todos los campos son obligatorios.', 'warning');
            return;
        }
        if (/\d/.test(nombre)) {
            Swal.fire('Nombre inválido', 'El nombre no debe contener números.', 'warning');
            return;
        }

        if (/[a-zA-Z]/.test(telefono)) {
            Swal.fire('Teléfono inválido', 'El teléfono no debe contener letras.', 'warning');
            return;
        }

        // Enviar AJAX para guardar
        $.ajax({
            url: URL_PY + 'personal/addPersonal',
            type: 'POST',
            data: {
                nombre: nombre,
                email: email,
                documento_identidad: documento,
                telefono: telefono,
                fecha_nac: fecha_nac,
                estado: 'ACTIVO'
            },
            dataType: 'json',
            success: function (resp) {
                if (resp.status === 'success') {
                    Swal.fire('¡Agregado!', 'El personal fue registrado correctamente.', 'success');
                    tablaPersonal.ajax.reload(null, false); // Actualiza la tabla sin recargar
                    // Limpiar campos
                    $('.form-group input[placeholder="Nombre del personal..."]').val('');
                    $('.form-group input[placeholder="Email..."]').val('');
                    $('.form-group input[placeholder="Doc. personal..."]').val('');
                    $('.form-group input[placeholder="Tel."]').val('');
                    $('.form-group input[type="date"]').val('');
                } else {
                    Swal.fire('Error', 'No se pudo registrar el personal.', 'error');
                }
            },
            error: function () {
                Swal.fire('Error', 'Ocurrió un error en el servidor.', 'error');
            }
        });
    });

    // BOTON PARA LIMPIAR LOS CAMPOS
    $('.btn-danger').on('click', function () {
        $('.form-group input[placeholder="Nombre del personal..."]').val('');
        $('.form-group input[placeholder="Email..."]').val('');
        $('.form-group input[placeholder="Doc. personal..."]').val('');
        $('.form-group input[placeholder="Tel."]').val('');
        $('.form-group input[type="date"]').val('');
    });
});

function inicializarDataTable() {
    const url = URL_PY + 'personal/getPersonal';
    tablaPersonal = $('#tablaPersonal').DataTable({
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
            {"data": "nombre", "width": "25%"},
            {"data": "documento_identidad", "width": "10%"},
            {"data": "telefono", "width": "25%"},
            {"data": "email", "width": "10%"},
            {
                "data": "estado",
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
                "width": "7%",
                "render": function (data, type, row) {
                    return `
                        <div class="btn-group">
                            <button type="button" data-id="${row.idpersonal}" class="btn btn-warning btn-sm editar" title="Editar Artículo">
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