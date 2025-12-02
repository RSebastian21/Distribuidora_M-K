// Guía de Remisión - Autocompletados de Transportista, Destinatario y Dirección
(function () {
    var buscarTransportistaTimeout = null;
    var buscarDestinatarioTimeout = null;

    var BASE = (typeof URL_PY !== 'undefined' ? URL_PY : '/');
    var endpointBuscarTransportista = BASE + 'transportista/busqueda';
    var endpointBuscarDestinatario = BASE + 'destinatario/busqueda';
    var endpointDirByDest = BASE + 'dirdestinatario/byDestinatario';

    // Expuesto global para oninput en el HTML
    window.buscarTransportista = function (term) {
        var $input = $('#Transportista');
        if ($input.length === 0) { $input = $('#transportista'); }
        var $list = $('#transportista-sugerencias');

        if (!$input.length || !$list.length) { return; }

        if (typeof term !== 'string') { term = $input.val(); }
        term = (term || '').trim();

        clearTimeout(buscarTransportistaTimeout);

        if (term.length < 3) {
            $list.empty().addClass('d-none');
            return;
        }

        buscarTransportistaTimeout = setTimeout(function () {
            $.ajax({
                url: endpointBuscarTransportista,
                type: 'GET',
                dataType: 'json',
                data: { term: term }
            })
            .done(function (resp) {
                var items = (resp && resp.data) ? resp.data : [];
                $list.empty();
                if (!items.length) {
                    $list.addClass('d-none');
                    return;
                }
                items.forEach(function (t) {
                    var texto = [(t && t.descripcion) ? t.descripcion : '', (t && t.ruc) ? t.ruc : '']
                        .filter(Boolean)
                        .join(' - ');
                    var $item = $('<button type="button" class="list-group-item list-group-item-action"></button>').text(texto);
                    $item.on('click', function () {
                        $input.val(texto);
                        $list.empty().addClass('d-none');
                    });
                    $list.append($item);
                });
                $list.removeClass('d-none');
            })
            .fail(function () {
                $list.empty().addClass('d-none');
            });
        }, 250);
    };

    // Expuesto global para oninput en el HTML
    window.buscarDestinatario = function (term) {
        var $input = $('#destinatario');
        var $list = $('#destinatario-sugerencias');
        var $dir = $('#direccion_destino');

        if (!$input.length || !$list.length) { return; }
        if (typeof term !== 'string') { term = $input.val(); }
        term = (term || '').trim();

        clearTimeout(buscarDestinatarioTimeout);
        if (term.length < 3) {
            $list.empty().addClass('d-none');
            return;
        }

        buscarDestinatarioTimeout = setTimeout(function () {
            $.ajax({
                url: endpointBuscarDestinatario,
                type: 'GET',
                dataType: 'json',
                data: { term: term }
            })
            .done(function (resp) {
                var items = (resp && resp.data) ? resp.data : [];
                $list.empty();
                if (!items.length) {
                    $list.addClass('d-none');
                    return;
                }
                items.forEach(function (d) {
                    var texto = [(d && d.nombre) ? d.nombre : '', (d && d.documento) ? d.documento : '']
                        .filter(Boolean)
                        .join(' - ');
                    var $item = $('<button type="button" class="list-group-item list-group-item-action"></button>').text(texto);
                    $item.on('click', function () {
                        $input.val(texto);
                        $list.empty().addClass('d-none');
                        if (d && d.iddestinatario) {
                            $.ajax({
                                url: endpointDirByDest + '/' + d.iddestinatario,
                                type: 'GET',
                                dataType: 'json'
                            }).done(function(resp2) {
                                var dirs = (resp2 && resp2.data) ? resp2.data : [];
                                var $dirList = $('#direccion-sugerencias');
                                $dirList.empty();
                                if (!dirs.length) {
                                    $dirList.addClass('d-none');
                                    return;
                                }
                                if (dirs.length === 1 && dirs[0].direccion) {
                                    $dir.val(dirs[0].direccion);
                                    $dirList.addClass('d-none');
                                    return;
                                }
                                dirs.forEach(function (row) {
                                    var label = row.direccion || '';
                                    if (!label) return;
                                    var $opt = $('<button type="button" class="list-group-item list-group-item-action"></button>').text(label);
                                    $opt.on('click', function () {
                                        $dir.val(label);
                                        $dirList.empty().addClass('d-none');
                                    });
                                    $dirList.append($opt);
                                });
                                $dirList.removeClass('d-none');
                            });
                        }
                    });
                    $list.append($item);
                });
                $list.removeClass('d-none');
            })
            .fail(function () {
                $list.empty().addClass('d-none');
            });
        }, 250);
    };

    // Cierre de listas al hacer click fuera
    $(document).on('click', function (e) {
        var $tList = $('#transportista-sugerencias');
        var $tInputs = $('#Transportista, #transportista');
        if (!$tList.is(e.target) && $tList.has(e.target).length === 0 && !$tInputs.is(e.target)) {
            $tList.empty().addClass('d-none');
        }

        var $dList = $('#destinatario-sugerencias');
        var $dInput = $('#destinatario');
        if (!$dList.is(e.target) && $dList.has(e.target).length === 0 && !$dInput.is(e.target)) {
            $dList.empty().addClass('d-none');
        }

        var $dirList = $('#direccion-sugerencias');
        var $dirInput = $('#direccion_destino');
        if (!$dirList.is(e.target) && $dirList.has(e.target).length === 0 && !$dirInput.is(e.target)) {
            $dirList.empty().addClass('d-none');
        }
    });
})();
