
/* =========================================================
   PIGIS LA ARAÑA
   Archivo: js/app.js
   Buscador, filtros y menú adaptable
   ========================================================= */

"use strict";

document.addEventListener("DOMContentLoaded", () => {
    iniciarMenu();
    iniciarCatalogo();
});

/* ---------------------------------------------------------
   MENÚ DE NAVEGACIÓN PARA CELULARES
   --------------------------------------------------------- */

function iniciarMenu() {
    const boton = document.getElementById("menu-toggle");
    const menu = document.getElementById("menu-principal");

    // Si la página no tiene menú, no hacemos nada.
    if (!boton || !menu) {
        return;
    }

    function cerrarMenu() {
        menu.classList.remove("abierto");
        boton.setAttribute("aria-expanded", "false");
    }

    boton.addEventListener("click", () => {
        const estaAbierto = menu.classList.toggle("abierto");

        boton.setAttribute(
            "aria-expanded",
            estaAbierto ? "true" : "false"
        );
    });

    // Cierra el menú al seleccionar un enlace.
    menu.querySelectorAll("a").forEach((enlace) => {
        enlace.addEventListener("click", cerrarMenu);
    });

    // Cierra el menú con Escape.
    document.addEventListener("keydown", (evento) => {
        if (evento.key === "Escape") {
            cerrarMenu();
        }
    });

    // Evita conservar el menú abierto al cambiar de móvil a escritorio.
    window.addEventListener("resize", () => {
        if (window.innerWidth > 650) {
            cerrarMenu();
        }
    });
}

/* ---------------------------------------------------------
   CATÁLOGO: BÚSQUEDA Y FILTROS
   --------------------------------------------------------- */

function iniciarCatalogo() {
    const rejilla = document.getElementById("rejilla-episodios");
    const buscador = document.getElementById("buscar-episodios");
    const contador = document.getElementById("contador");
    const sinResultados = document.getElementById("sin-resultados");

    // episodio.php también carga este archivo, pero no tiene catálogo.
    if (!rejilla) {
        return;
    }

    const tarjetas = Array.from(
        rejilla.querySelectorAll(".tarjeta-episodio")
    );

    const botonesFiltro = Array.from(
        document.querySelectorAll(".filtro[data-categoria]")
    );

    let categoriaActiva = "Todos";

    function normalizar(texto) {
        return String(texto)
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .toLocaleLowerCase("es")
            .trim();
    }

    function actualizarCatalogo() {
        const consulta = normalizar(buscador ? buscador.value : "");
        let visibles = 0;

        tarjetas.forEach((tarjeta) => {
            const titulo = normalizar(
                tarjeta.dataset.titulo || ""
            );

            const categoria = tarjeta.dataset.categoria || "";

            const descripcion = normalizar(
                tarjeta.querySelector(".tarjeta-contenido p")?.textContent || ""
            );

            const coincideCategoria =
                categoriaActiva === "Todos" ||
                categoria === categoriaActiva;

            const coincideBusqueda =
                consulta === "" ||
                titulo.includes(consulta) ||
                categoria.includes(consulta) ||
                descripcion.includes(consulta);

            const mostrar = coincideCategoria && coincideBusqueda;

            tarjeta.hidden = !mostrar;

            if (mostrar) {
                visibles++;
            }
        });

        if (contador) {
            contador.textContent =
                visibles + (visibles === 1 ? " episodio" : " episodios");
        }

        if (sinResultados) {
            sinResultados.hidden = visibles !== 0;
        }
    }

    // Búsqueda en tiempo real.
    if (buscador) {
        buscador.addEventListener("input", actualizarCatalogo);
    }

    // Filtros de categorías.
    botonesFiltro.forEach((boton) => {
        boton.addEventListener("click", () => {
            categoriaActiva = boton.dataset.categoria || "Todos";

            botonesFiltro.forEach((otroBoton) => {
                const activo = otroBoton === boton;

                otroBoton.classList.toggle("activo", activo);
                otroBoton.setAttribute(
                    "aria-pressed",
                    activo ? "true" : "false"
                );
            });

            actualizarCatalogo();
        });
    });

    // Estado inicial.
    actualizarCatalogo();
}
