import { Notyf } from 'notyf';
import 'notyf/notyf.min.css';
import Swal from 'sweetalert2';

// Instancia global de Notyf (avisos flotantes ligeros)
const notyf = new Notyf({
    duration: 3500,
    position: { x: 'right', y: 'bottom' },
    dismissible: false,
    types: [
        {
            type: 'info',
            background: '#2563eb',
            icon: false,
        },
        {
            type: 'warning',
            background: '#d97706',
            icon: false,
        },
    ],
});

window.notificarToast = function (mensaje, tipo = 'success') {
    if (!mensaje) return;
    if (tipo === 'error') {
        notyf.error(mensaje);
    } else if (tipo === 'info' || tipo === 'warning') {
        notyf.open({ type: tipo, message: mensaje });
    } else {
        notyf.success(mensaje);
    }
};

// Helpers globales de SweetAlert2 adaptados al tema claro/oscuro
window.swalTema = function () {
    const esOscuro = document.documentElement.classList.contains('dark');
    return {
        background: esOscuro ? '#0b192c' : '#f8fafc',
        color: esOscuro ? '#e0f2fe' : '#0b2f5b',
        confirmButtonColor: '#2563eb',
        cancelButtonColor: esOscuro ? '#334155' : '#64748b',
    };
};

window.bienvenidaSwal = function (mensaje, { icon = 'success', timer = 1800 } = {}) {
    if (!mensaje) return;

    return Swal.fire({
        ...window.swalTema(),
        position: 'center',
        icon,
        title: mensaje,
        showConfirmButton: false,
        timer,
    });
};

window.alertaSwal = function ({ icon = 'info', title = '', text = '', confirmButtonText = 'Aceptar' }) {
    return Swal.fire({
        ...window.swalTema(),
        icon,
        title,
        text,
        confirmButtonText,
    });
};

window.confirmarSwal = function ({
    title = '¿Estás seguro?',
    text = 'Esta acción no se puede deshacer.',
    icon = 'warning',
    confirmButtonText = 'Sí, continuar',
    cancelButtonText = 'Cancelar',
    confirmButtonColor = '#dc2626',
}) {
    return Swal.fire({
        ...window.swalTema(),
        icon,
        title,
        text,
        showCancelButton: true,
        confirmButtonText,
        cancelButtonText,
        confirmButtonColor,
        reverseButtons: true,
    });
};

window.confirmarCerrarSesion = function (form) {
    if (!form) return;

    const btn = form.querySelector('button[type="submit"]');

    window.confirmarSwal({
        title: '¿Cerrar sesión?',
        text: 'Se cerrará tu sesión actual en el panel administrativo.',
        icon: 'question',
        confirmButtonText: 'Sí, cerrar sesión',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#dc2626',
    }).then((result) => {
        if (result.isConfirmed) {
            if (btn) btn.disabled = true;
            form.submit();
        } else if (btn) {
            btn.disabled = false;
        }
    });
};

// Abrir/cerrar submenús del sidebar (Inventario, General)
window.toggleMenu = function (menuId) {
    const submenu = document.getElementById(menuId + "-submenu");
    const arrow = document.getElementById(menuId + "-arrow");

    if (submenu) {
        submenu.classList.toggle("open");
    }
    if (arrow) {
        arrow.classList.toggle("rotated");
    }
};

// Mostrar/ocultar el sidebar en móviles
function toggleSidebar() {
    const sidebar = document.getElementById("app-sidebar");
    const backdrop = document.getElementById("sidebar-backdrop");

    if (sidebar && backdrop) {
        sidebar.classList.toggle("mobile-open");
        backdrop.classList.toggle("active");
    }
}

// Hacer la función accesible globalmente
window.toggleSidebar = toggleSidebar;

/**
- Reabre un modal tras un fallo de validación y, si la página muestra una
- lista de errores (.alert-list), la copia dentro del modal para que el
- usuario la vea sin tener que cerrarlo (antes quedaba fuera de pantalla).
 */
window.reabrirModalConErrores = function (modalId) {
    window.abrirModal(modalId);

    const modal = document.getElementById(modalId);
    const alertList = document.querySelector('.alert-list');

    if (!modal || !alertList || !alertList.innerText.trim()) return;
    if (modal.querySelector('.modal-errors')) return; // ya inyectado

    const box = document.createElement('div');
    box.className = 'alert-list modal-errors';
    box.innerHTML = alertList.innerHTML;

    const header = modal.querySelector('.modal-header');
    if (header) {
        header.insertAdjacentElement('afterend', box);
    } else {
        modal.insertBefore(box, modal.firstChild);
    }
};

/**
- Protección anti doble-envío: al enviar un formulario nativo se deshabilita
- su botón de envío para evitar POSTs duplicados por doble clic.
- Si el envío se cancela (p. ej. un onsubmit que retorna false), no se toca.
 */
document.addEventListener('submit', function (event) {
    if (event.defaultPrevented) return;

    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;

    const btn = form.querySelector('button[type="submit"]');
    if (btn) btn.disabled = true;
});

/**
- Reloj en vivo del topbar: muestra la fecha y la hora en formato de 12 horas
- con AM/PM (ej. 04:41:07 PM / mar, 01 dic 2026). Se actualiza cada segundo.
 */
(function () {
    const fechaEl = document.getElementById('topbar-clock-date');
    const horaEl = document.getElementById('topbar-clock-time');

    if (!fechaEl || !horaEl) return;

    const fmtHora = new Intl.DateTimeFormat('es-PE', {
        hour12: true,
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
    });

    const fmtFecha = new Intl.DateTimeFormat('es-PE', {
        weekday: 'short',
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });

    function tick() {
        const ahora = new Date();
        const horaFormateada = fmtHora
        .format(ahora)
        .replace(/\ba\.?\s*m\.?\b/i, 'AM')
        .replace(/\bp\.?\s*m\.?\b/i, 'PM')
        .replace(/\./g, '')
        .toUpperCase();

        horaEl.textContent = horaFormateada;
        fechaEl.textContent = fmtFecha.format(ahora);
    }

    tick();
    setInterval(tick, 1000);
})();