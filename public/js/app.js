// URL base de la API
const API_URL = '/plantilla/api/products';//'/api/products'; //'/plantilla 2/api/products';

// Elementos HTML
const productForm = document.getElementById('productForm');
const productTable = document.getElementById('productTable');

const productId = document.getElementById('productId');
const nombre = document.getElementById('nombre');
const descripcion = document.getElementById('descripcion');
const precio = document.getElementById('precio');
const activo = document.getElementById('activo');

const formTitle = document.getElementById('formTitle');
const btnGuardar = document.getElementById('btnGuardar');
const btnCancelar = document.getElementById('btnCancelar');
const mensaje = document.getElementById('mensaje');


// Función general para consumir la API
async function request(url, options = {}) {

    const response = await fetch(url, {
        ...options,
        headers: {
            'Content-Type': 'application/json',
            ...options.headers
        }
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
        throw new Error(result.message || 'Error al consumir la API');
    }

    return result;
}


// LISTAR PRODUCTOS
async function listarProductos() {

    try {

        const response = await request(API_URL);

        const products = response.data;

        productTable.innerHTML = '';

        if (products.length === 0) {

            productTable.innerHTML = `
                <tr>
                    <td colspan="6">No hay productos registrados</td>
                </tr>
            `;

            return;
        }

        products.forEach(product => {

            const tr = document.createElement('tr');

            const estado = product.activo == 1 || product.activo === true;

            tr.innerHTML = `
                <td>${product.id}</td>
                <td>${escapeHTML(product.nombre)}</td>
                <td>${escapeHTML(product.descripcion ?? '')}</td>
                <td>$${Number(product.precio).toLocaleString('es-CO')}</td>
                <td>
                    <span class="${estado ? 'estado-activo' : 'estado-inactivo'}">
                        ${estado ? 'Activo' : 'Inactivo'}
                    </span>
                </td>
                <td>
                    <button class="edit" data-action="edit" data-id="${product.id}">
                        Editar
                    </button>

                    <button class="delete" data-action="delete" data-id="${product.id}">
                        Eliminar
                    </button>
                </td>
            `;

            productTable.appendChild(tr);

        });

    } catch (error) {

        mensaje.textContent = ' - No se pudo listar los productos';

        logger.error(error.message);

    }
}


// ESCAPAR TEXTO HTML
function escapeHTML(value) {

    return String(value).replace(/[&<>"']/g, character => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[character]);

}


// CREAR O ACTUALIZAR PRODUCTO
productForm.addEventListener('submit', async function(event) {
    console.log('edwin');
    

    event.preventDefault();

    const id = productId.value;

    console.log('edwin', id);

    const data = {
        nombre: nombre.value.trim(),
        descripcion: descripcion.value.trim(),
        precio: Number(precio.value),
        activo: activo.checked
    };

    console.log('edwin', data);

    try {

        if (id) {

            // ACTUALIZAR
            await request(`${API_URL}/${id}`, {
                method: 'PUT',
                body: JSON.stringify(data)
            });

            mensaje.textContent = 'Producto actualizado correctamente';
            console.log('edwin', 'Producto actualizado correctamente');
            

        } else {

            // CREAR
            await request(API_URL, {
                method: 'POST',
                body: JSON.stringify(data)
            });

            mensaje.textContent = 'Producto creado correctamente';
            console.log('edwin', 'Producto creado correctamente');
        }

        limpiarFormulario();

        await listarProductos();

    } catch (error) {

        mensaje.textContent = error.message + ' - No se pudo guardar el producto';
        console.log('edwin', error.message + ' - No se pudo guardar el producto');

    }

});


// CONSULTAR PRODUCTO PARA EDITAR
async function editarProducto(id) {

    try {

        const response = await request(`${API_URL}/${id}`);

        const product = response.data;

        productId.value = product.id;
        nombre.value = product.nombre;
        descripcion.value = product.descripcion ?? '';
        precio.value = product.precio;
        activo.checked = product.activo == 1 || product.activo === true;

        formTitle.textContent = 'Editar producto';
        btnGuardar.textContent = 'Actualizar producto';
        btnCancelar.hidden = false;

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });

    } catch (error) {

        mensaje.textContent = error.message + ' - No se pudo consultar el producto para editar';

    }

}


// ELIMINAR PRODUCTO
async function eliminarProducto(id) {

    if (!confirm('¿Estás seguro de eliminar este producto?')) {
        return;
    }

    try {

        await request(`${API_URL}/${id}`, {
            method: 'DELETE'
        });

        mensaje.textContent = 'Producto eliminado correctamente';

        await listarProductos();

    } catch (error) {

        mensaje.textContent = error.message + ' - No se pudo eliminar el producto';

    }

}


// DELEGACIÓN DE EVENTOS DE LA TABLA
productTable.addEventListener('click', function(event) {

    const button = event.target.closest('button[data-action]');

    if (!button) return;

    const id = button.dataset.id;

    if (button.dataset.action === 'edit') {
        editarProducto(id);
    }

    if (button.dataset.action === 'delete') {
        eliminarProducto(id);
    }

});


// LIMPIAR FORMULARIO
function limpiarFormulario() {

    productForm.reset();

    productId.value = '';

    formTitle.textContent = 'Crear producto';

    btnGuardar.textContent = 'Guardar producto';

    btnCancelar.hidden = true;

}


// CANCELAR EDICIÓN
btnCancelar.addEventListener('click', limpiarFormulario);


// INICIAR APLICACIÓN
listarProductos();