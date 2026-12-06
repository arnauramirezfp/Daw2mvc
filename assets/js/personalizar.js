// Recalcula en pantalla el precio del producto al marcar ingredientes extra.
// (El precio que se cobra siempre lo calcula el servidor; esto es solo informativo.)
document.querySelectorAll('[data-personalizar]').forEach((bloque) => {
    const total = bloque.querySelector('[data-precio-total]');
    const base = parseFloat(bloque.dataset.precioBase) || 0;
    const extras = [...bloque.querySelectorAll('input[name="extra[]"]')];

    const formato = new Intl.NumberFormat('es-ES', { style: 'currency', currency: 'EUR' });

    const actualizar = () => {
        const suma = extras
            .filter((e) => e.checked)
            .reduce((acc, e) => acc + (parseFloat(e.dataset.precio) || 0), 0);
        total.textContent = formato.format(base + suma);
    };

    extras.forEach((e) => e.addEventListener('change', actualizar));
    actualizar();
});