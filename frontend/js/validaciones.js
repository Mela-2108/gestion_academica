document.addEventListener("DOMContentLoaded", function () {
    const campos = document.querySelectorAll("[data-mensaje]");

    campos.forEach(function (campo) {
        campo.addEventListener("invalid", function () {
            campo.setCustomValidity(campo.dataset.mensaje);
        });

        campo.addEventListener("input", function () {
            campo.setCustomValidity("");
        });
    });

    const numericos = document.querySelectorAll("[data-solo-numeros]");

    numericos.forEach(function (campo) {
        campo.addEventListener("input", function () {
            campo.value = campo.value.replace(/[^0-9]/g, "");
        });
    });

    const inicio = document.getElementById("fecha_inicio");
    const fin = document.getElementById("fecha_fin");

    if (inicio && fin) {
        fin.min = inicio.value;

        inicio.addEventListener("change", function () {
            fin.min = inicio.value;
        });
    }
});
