/**
 * Preferencias del panel guardadas en localStorage (segunda función de web storage,
 * además de la sesión en sessionStorage): última vista abierta y orden elegido en cada lista.
 */
export class PreferenciasPanel {
    constructor(clave = "claudeats_admin_prefs") {
        this.clave = clave;
        this.datos = this.leer();
    }

    leer() {
        try { return JSON.parse(localStorage.getItem(this.clave)) ?? {}; } catch { return {}; }
    }

    obtener(nombre, defecto) {
        return this.datos[nombre] ?? defecto;
    }

    guardar(nombre, valor) {
        this.datos[nombre] = valor;
        try { localStorage.setItem(this.clave, JSON.stringify(this.datos)); } catch { /* sin espacio o bloqueado */ }
    }

    borrar() {
        this.datos = {};
        try { localStorage.removeItem(this.clave); } catch { /* nada */ }
    }
}