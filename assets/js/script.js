// Funciones generales para el sistema
document.addEventListener('DOMContentLoaded', function() {
    // Activar tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Mostrar mensajes de alerta
    const alertas = document.querySelectorAll('.alert');
    alertas.forEach(alerta => {
        setTimeout(() => {
            alerta.classList.add('fade');
            setTimeout(() => alerta.remove(), 300);
        }, 5000);
    });
    
    // Validación de formularios
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
    
    // Manejo de select2 (si se usa)
    if (jQuery && jQuery.fn.select2) {
        jQuery('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%'
        });
    }
});

// Función para confirmar acciones
function confirmarAccion(mensaje) {
    return confirm(mensaje || '¿Estás seguro de realizar esta acción?');
}

// Función para calcular totales en formularios de venta/pedido
function calcularTotal() {
    const filas = document.querySelectorAll('.producto-fila');
    let total = 0;
    
    filas.forEach(fila => {
        const cantidad = parseFloat(fila.querySelector('.cantidad').value) || 0;
        const precio = parseFloat(fila.querySelector('.precio').value) || 0;
        const subtotal = cantidad * precio;
        
        fila.querySelector('.subtotal').value = subtotal.toFixed(2);
        total += subtotal;
    });
    
    document.getElementById('total').value = total.toFixed(2);
    return total;
}

// Función para agregar fila de producto
function agregarFilaProducto() {
    const tabla = document.getElementById('productos-tabla');
    const tbody = tabla.querySelector('tbody');
    const fila = tbody.querySelector('tr').cloneNode(true);
    
    // Limpiar valores
    fila.querySelectorAll('input, select').forEach(input => {
        if (input.type !== 'hidden') {
            input.value = '';
        }
    });
    
    // Agregar evento para eliminar fila
    fila.querySelector('.eliminar-fila').addEventListener('click', function() {
        if (tbody.querySelectorAll('tr').length > 1) {
            fila.remove();
            calcularTotal();
        }
    });
    
    tbody.appendChild(fila);
    
    // Inicializar select2 si existe
    if (jQuery && jQuery.fn.select2) {
        jQuery(fila.querySelector('select')).select2({
            theme: 'bootstrap-5',
            width: '100%'
        });
    }
    
    // Agregar eventos para calcular
    fila.querySelector('.cantidad').addEventListener('change', calcularTotal);
    fila.querySelector('.precio').addEventListener('change', calcularTotal);
    
    return fila;
}