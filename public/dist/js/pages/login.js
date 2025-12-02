//======================= ABRIR Y CERRRAR OJITO =======================
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('txtpassword');
    const toggle = document.getElementById('togglePassword');
    const iconEye = document.getElementById('icon-eye');
    const iconLock = document.getElementById('icon-lock');

    toggle.addEventListener('click', function () {
        if (input.value.length === 0) return;

        const isPassword = input.type === "password";
        input.type = isPassword ? "text" : "password";
        iconEye.classList.toggle('fa-eye');
        iconEye.classList.toggle('fa-eye-slash');
    });

    input.addEventListener('input', function () {
        if (input.value.length > 0) {
            iconLock.classList.add('d-none');
            iconEye.classList.remove('d-none');
            iconEye.classList.add('fa-eye');
            iconEye.classList.remove('fa-eye-slash');
        } else {
            iconEye.classList.add('d-none');
            iconLock.classList.remove('d-none');
            input.type = "password";
        }
    });
});

// ================== INICIAR SESIÓN AL PRESIONAR ENTER ==================
$(document).ready(function () {
    $('#txtpassword, #cbousuario').on('keypress', function (e) {
        if (e.which === 13) { // 13 es el código de Enter
            e.preventDefault(); // Evita que el formulario se envíe de manera tradicional
            loguear(); // Llama a tu función de login
        }
    });
});

// ================== FUNCIONES DE COOKIES ==================

// Guarda las cookie
function setCookie(nombre, valor, dias) {
    let fecha = new Date();
    fecha.setTime(fecha.getTime() + (dias * 24 * 60 * 60 * 1000));
    let expira = "expires=" + fecha.toUTCString();
    document.cookie = nombre + "=" + valor + ";" + expira + ";path=/";
}

// Lee las cookie
function getCookie(nombre) {
    let nombreEQ = nombre + "=";
    let cookies = document.cookie.split(';');
    for (let i = 0; i < cookies.length; i++) {
        let c = cookies[i].trim();
        if (c.indexOf(nombreEQ) === 0) {
            return c.substring(nombreEQ.length, c.length);
        }
    }
    return null;
}

// Borra las cookie
function borrarCookie(nombre) {
    document.cookie = nombre + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
}

// ================== FUNCIÓN DE LOGIN ==================
function loguear() {
    var clave = $('#txtpassword').val().trim();
    var usuario = $('#cbousuario').val();
    var recordar = $('#remember').is(':checked');

    // Validaciones 

    if (clave === '') {
        Swal.fire({
            icon: "error",
            title: "INICIO DE SESIÓN",
            text: "INGRESE SU CONTRASEÑA"
        });
        return;
    }

    // Guarda o borra las cookies segun el cuadrito
    if (recordar) {
        setCookie('usuarioRecordado', usuario, 30);
        setCookie('recordarMarcado', 'true', 30);
    } else {
        borrarCookie('usuarioRecordado');
        borrarCookie('recordarMarcado');
    }


    var parametros = $.param({ clave: clave, usuario: usuario });
    const url = URLPY + 'login/login';

    // Enviar la petición AJAX  
    $.ajax({
        type: "POST",
        url: url,
        data: parametros,
        dataType: "json",
        success: function (response) {

            if (response.message == 'Usuario o Contraseña incorrecta') {
                Swal.fire({
                    icon: "error",
                    title: "INICIO DE SESIÓN",
                    text: response.message
                });
            } else {
                window.location.href = URLPY + 'dashboard'; // Redirige correctamente
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            Swal.fire({
                icon: "error",
                title: "ERROR EN LA PETICIÓN",
                text: "Ocurrió un problema al intentar iniciar sesión. Inténtelo de nuevo.",
                footer: "Detalles: " + textStatus + " - " + errorThrown
            });
        }
    });
}
// ================== AUTOCOMPLETADO AL CARGAR ==================
$(document).ready(function () {
    let usuario = getCookie('usuarioRecordado');
    let clave = getCookie('passRecordado');
    let recordar = getCookie('recordarMarcado');

    if (usuario) {
        $('#cbousuario').val(usuario);
    }
    if (clave) {
        $('#txtpassword').val(clave);
    }
    if (recordar === 'true') {
        $('#remember').prop('checked', true);
    }
});