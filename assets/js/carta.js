
document.addEventListener('DOMContentLoaded', function () {

    const botones = document.querySelectorAll('.filtro');
    const productos = document.querySelectorAll('.producto');

    const categorias = {
        clasicos: { id: '4', limite: 6 },
        temporada: { id: '7', limite: 4 },
        vegetarianos: { id: '6', limite: 3 },
        combos: { id: '8', limite: 4 },
        grupos: { id: '9', limite: 2 }
    };

    function filtrarProductos(filtro) {
        const categoria = categorias[filtro];

        if (!categoria) return;

        botones.forEach(boton => {
            boton.classList.remove('activo');
        });

        const botonActivo = document.querySelector(
            `.filtro[data-filtro="${filtro}"]`
        );

        if (botonActivo) {
            botonActivo.classList.add('activo');
        }

        let contador = 0;

        productos.forEach(producto => {

            if (
                producto.dataset.categoria === categoria.id &&
                contador < categoria.limite
            ) {
                producto.classList.remove('oculto');;
                contador++;
            } else {
                producto.classList.add('oculto');;
            }

        });

        console.log('Productos mostrados:', contador);
    }

    botones.forEach(boton => {
        boton.addEventListener('click', function () {
            filtrarProductos(this.dataset.filtro);
        });
    });

    filtrarProductos('clasicos');

});
