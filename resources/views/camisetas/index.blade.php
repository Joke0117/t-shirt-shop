@extends('layouts.admin')

@section('content')
<div class="container mx-auto py-8 max-w-5xl">
    <!-- Título -->
    <h1 class="text-4xl font-extrabold text-gray-800 mb-6">👕 Gestión de Camisetas</h1>

    <!-- Alertas -->
    <div id="alert-container" class="hidden mb-4"></div>

    <!-- Botón nueva camiseta -->
    <button id="btn-add" class="bg-gray-200 text-gray-800 font-semibold px-6 py-2 rounded-xl shadow hover:bg-gray-300 transition mb-4">
        ➕ Nueva Camiseta
    </button>

    <!-- Formulario desplegable -->
    <div id="form-container" class="hidden bg-white shadow-lg rounded-xl p-6 mb-6 border border-gray-200">
        <h2 id="form-title" class="text-2xl font-bold text-gray-800 mb-4">Nueva Camiseta</h2>
        <form id="form-camiseta" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" id="camiseta_id" name="camiseta_id">

            <div>
                <label class="block text-gray-700 font-semibold mb-1">Nombre</label>
                <input type="text" id="name" name="name"
                    class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Nombre de la camiseta">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1">Equipo</label>
                <input type="text" id="equipo" name="equipo"
                    class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Nombre del equipo">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1">Descripción</label>
                <textarea id="description" name="description"
                    class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Descripción de la camiseta"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Precio</label>
                    <input type="number" step="0.01" id="price" name="price"
                        class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                        placeholder="0.00">
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Stock</label>
                    <input type="number" id="stock" name="stock"
                        class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                        placeholder="0">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Talla</label>
                    <select id="talla" name="talla"
                        class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                        <option value="S">S</option>
                        <option value="M">M</option>
                        <option value="L">L</option>
                        <option value="XL">XL</option>
                        <option value="XXL">XXL</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Categoría</label>
                    <select id="category_id" name="category_id"
                        class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                        @foreach(\App\Models\Category::where('is_active', 1)->get() as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1">Imagen</label>
                <input type="file" id="image" name="image" class="w-full">
            </div>

            <div class="flex justify-end gap-4 mt-4">
                <button type="button" id="btn-cancel"
                    class="bg-gray-200 text-gray-800 font-semibold px-6 py-2 rounded-xl hover:bg-gray-300 transition">
                    Cancelar
                </button>
                <button type="submit"
                    class="bg-blue-600 text-white font-semibold px-6 py-2 rounded-xl hover:bg-blue-700 transition">
                    Guardar
                </button>
            </div>
        </form>
    </div>

    <!-- Tabla elegante -->
    <div class="overflow-x-auto">
        <table class="w-full bg-white shadow-lg rounded-xl overflow-hidden">
            <thead class="bg-white">
                <tr class="uppercase text-sm font-semibold text-gray-900">
                    <th class="px-6 py-3 text-left">Imagen</th>
                    <th class="px-6 py-3 text-left">Nombre</th>
                    <th class="px-6 py-3 text-left">Equipo</th>
                    <th class="px-6 py-3 text-left">Precio</th>
                    <th class="px-6 py-3 text-left">Stock</th>
                    <th class="px-6 py-3 text-left">Talla</th>
                    <th class="px-6 py-3 text-left">Categoría</th>
                    <th class="px-6 py-3 text-left">Estado</th> <!-- texto -->
                    <th class="px-6 py-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody id="camisetas-table" class="text-gray-700 text-sm">
                @foreach($camisetas as $c)
                    <tr data-id="{{ $c->id }}" class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-3">
                            @if($c->image_path)
                                <img src="{{ asset('storage/'.$c->image_path) }}" class="h-12 w-12 object-cover rounded">
                            @else
                                <span class="text-gray-400 italic">Sin imagen</span>
                            @endif
                        </td>
                        <td class="px-6 py-3">{{ $c->name }}</td>
                        <td class="px-6 py-3">{{ $c->productable->equipo ?? '-' }}</td>
                        <td class="px-6 py-3">${{ number_format($c->price, 2, '.', ',') }}</td>
                        <td class="px-6 py-3">{{ $c->stock }}</td>
                        <td class="px-6 py-3">{{ $c->talla }}</td>
                        <td class="px-6 py-3" data-category-id="{{ $c->category->id ?? '' }}">
                            {{ $c->category->name ?? '-' }}
                        </td>

                        <!-- ESTADO solo texto -->
                        <td class="px-6 py-3 estado-cell">
                            {{ $c->is_active ? 'Activo' : 'Inactivo' }}
                        </td>

                        <!-- ACCIONES: Editar / Eliminar / Activar/Desactivar -->
                        <td class="px-6 py-3 flex gap-2 items-center">
                            <button class="btn-edit bg-yellow-100 text-yellow-800 font-medium px-3 py-1 rounded hover:bg-yellow-200 transition">✏️ Editar</button>

                            <button class="btn-delete bg-red-100 text-red-800 font-medium px-3 py-1 rounded hover:bg-red-200 transition">🗑️ Eliminar</button>

                            <button class="btn-toggle px-3 py-1 rounded font-medium text-sm
                                {{ $c->is_active ? 'bg-red-100 text-red-800 hover:bg-red-200' : 'bg-green-100 text-green-800 hover:bg-green-200' }}">
                                {{ $c->is_active ? 'Desactivar' : 'Activar' }}
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
const formContainer = document.getElementById('form-container');
const form = document.getElementById('form-camiseta');
const btnAdd = document.getElementById('btn-add');
const btnCancel = document.getElementById('btn-cancel');
const tableBody = document.getElementById('camisetas-table');
const alertContainer = document.getElementById('alert-container');
const catSelect = document.getElementById('category_id');
let editingId = null;

// Helper: nombre visible de la categoría seleccionada
function selectedCategoryName() {
    const opt = catSelect.options[catSelect.selectedIndex];
    return opt ? opt.text : '-';
}

// CSRF helper: busca en meta[name="csrf-token"] primero, después en el input _token
function getCsrf() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    if (meta) return meta.getAttribute('content');
    const inp = document.querySelector('input[name=_token]');
    return inp ? inp.value : '';
}

// Función alerta elegante
function showAlert(message, type = "success") {
    const colors = {
        success: "bg-green-100 text-green-800 border-green-300",
        error: "bg-red-100 text-red-800 border-red-300",
        warning: "bg-yellow-100 text-yellow-800 border-yellow-300",
        info: "bg-blue-100 text-blue-800 border-blue-300",
    };
    alertContainer.className = `mb-4 p-4 rounded-xl border ${colors[type]}`;
    alertContainer.innerHTML = message;
    alertContainer.classList.remove("hidden");

    setTimeout(() => {
        alertContainer.classList.add("hidden");
    }, 5000);
}

// Mostrar formulario
btnAdd.addEventListener('click', () => {
    form.reset();
    editingId = null;
    document.getElementById('form-title').innerText = "Nueva Camiseta";
    formContainer.classList.remove('hidden');
    formContainer.scrollIntoView({ behavior: 'smooth' });
});

// Cancelar formulario
btnCancel.addEventListener('click', () => {
    formContainer.classList.add('hidden');
});

// Helper: HTML del botón toggle según estado
function toggleButtonHtml(isActive) {
    const classes = isActive
        ? 'btn-toggle px-3 py-1 rounded font-medium text-sm bg-red-100 text-red-800 hover:bg-red-200'
        : 'btn-toggle px-3 py-1 rounded font-medium text-sm bg-green-100 text-green-800 hover:bg-green-200';
    const text = isActive ? 'Desactivar' : 'Activar';
    return `<button class="${classes}">${text}</button>`;
}

// Guardar o editar
form.addEventListener('submit', async (e) => {
    e.preventDefault();
    let url = '/camisetas';
    let method = 'POST';
    if (editingId) {
        url = `/camisetas/${editingId}`;
        method = 'POST';
    }

    let formData = new FormData(form);
    if (editingId) formData.append('_method', 'PUT');

    try {
        const res = await fetch(url, { method, body: formData });
        if (!res.ok) {
            if (res.status === 422) {
                const errorData = await res.json();
                let errors = Object.values(errorData.errors).flat().join("<br>");
                showAlert("Errores de validación:<br>" + errors, "error");
            } else if (res.status === 404) {
                showAlert("❌ Recurso no encontrado (404)", "error");
            } else if (res.status === 500) {
                showAlert("⚠️ Error interno del servidor (500)", "error");
            } else {
                showAlert("Error inesperado (" + res.status + ")", "error");
            }
            return;
        }

        const data = await res.json();
        if (data.camiseta) {
            showAlert(data.message, "success");

            if (editingId) {
                // Actualizar fila existente
                const row = tableBody.querySelector(`tr[data-id="${editingId}"]`);
                if (!row) {
                    formContainer.classList.add('hidden');
                    return;
                }

                row.querySelector('td:nth-child(2)').innerText = data.camiseta.name;
                row.querySelector('td:nth-child(3)').innerText = data.camiseta.equipo ?? "-";
                row.querySelector('td:nth-child(4)').innerText = "$" + parseFloat(data.camiseta.price).toFixed(2);
                row.querySelector('td:nth-child(5)').innerText = data.camiseta.stock;
                row.querySelector('td:nth-child(6)').innerText = data.camiseta.talla;

                // Actualizar categoría visible usando el texto del select
                const catCell = row.querySelector('td[data-category-id]');
                catCell.textContent = selectedCategoryName();
                catCell.setAttribute('data-category-id', data.camiseta.category_id ?? "");

                // Actualizar imagen también
                const imgCell = row.querySelector('td:nth-child(1)');
                if (data.camiseta.image_path) {
                    imgCell.innerHTML = `<img src="/storage/${data.camiseta.image_path}?t=${Date.now()}" 
                        class="h-12 w-12 object-cover rounded">`;
                } else {
                    imgCell.innerHTML = '<span class="text-gray-400 italic">Sin imagen</span>';
                }

                // Si el backend devuelve el estado, actualiza la celda Estado y el botón toggle
                if (typeof data.camiseta.is_active !== 'undefined') {
                    const estadoCell = row.querySelector('.estado-cell');
                    estadoCell.textContent = data.camiseta.is_active ? 'Activo' : 'Inactivo';

                    const actionCell = row.querySelector('td:last-child');
                    const existingToggle = actionCell.querySelector('.btn-toggle');
                    if (existingToggle) {
                        existingToggle.outerHTML = toggleButtonHtml(data.camiseta.is_active);
                    }
                }
            } else {
                // Nueva fila (incluye columna Estado + acciones con toggle)
                const isActive = !!data.camiseta.is_active;
                const imgHtml = data.camiseta.image_path
                    ? `<img src="/storage/${data.camiseta.image_path}" class="h-12 w-12 object-cover rounded">`
                    : '<span class="text-gray-400 italic">Sin imagen</span>';

                tableBody.insertAdjacentHTML('beforeend', `
                    <tr data-id="${data.camiseta.id}" class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-3">${imgHtml}</td>
                        <td class="px-6 py-3">${data.camiseta.name}</td>
                        <td class="px-6 py-3">${data.camiseta.equipo ?? '-'}</td>
                        <td class="px-6 py-3">$${parseFloat(data.camiseta.price).toFixed(2)}</td>
                        <td class="px-6 py-3">${data.camiseta.stock}</td>
                        <td class="px-6 py-3">${data.camiseta.talla}</td>
                        <td class="px-6 py-3" data-category-id="${data.camiseta.category_id ?? ''}">${selectedCategoryName()}</td>
                        <td class="px-6 py-3 estado-cell">${isActive ? 'Activo' : 'Inactivo'}</td>
                        <td class="px-6 py-3 flex gap-2 items-center">
                            <button class="btn-edit bg-yellow-100 text-yellow-800 font-medium px-3 py-1 rounded hover:bg-yellow-200 transition">✏️ Editar</button>
                            <button class="btn-delete bg-red-100 text-red-800 font-medium px-3 py-1 rounded hover:bg-red-200 transition">🗑️ Eliminar</button>
                            ${toggleButtonHtml(isActive)}
                        </td>
                    </tr>
                `);
            }

            formContainer.classList.add('hidden');
        }
    } catch (error) {
        showAlert("❌ Error de conexión con el servidor", "error");
    }
});

// Delegación de eventos (Editar / Eliminar / Toggle)
tableBody.addEventListener('click', async (e) => {
    const editBtn = e.target.closest('.btn-edit');
    const deleteBtn = e.target.closest('.btn-delete');
    const toggleBtn = e.target.closest('.btn-toggle');

    // EDITAR
    if (editBtn) {
        const row = editBtn.closest('tr');
        editingId = row.dataset.id;

        const res = await fetch(`/camisetas/${editingId}`);
        if (!res.ok) {
            showAlert("Error cargando datos (" + res.status + ")", "error");
            return;
        }

        const data = await res.json();
        document.getElementById('name').value = data.name;
        document.getElementById('equipo').value = data.equipo ?? '';
        document.getElementById('description').value = data.description ?? '';
        document.getElementById('price').value = data.price;
        document.getElementById('stock').value = data.stock;
        document.getElementById('talla').value = data.talla;
        document.getElementById('category_id').value = data.category_id;

        document.getElementById('form-title').innerText = "Editar Camiseta";
        formContainer.classList.remove('hidden');
        formContainer.scrollIntoView({ behavior: 'smooth' });
    }

    // ELIMINAR
    if (deleteBtn) {
        if (!confirm("¿Eliminar camiseta?")) return;
        const row = deleteBtn.closest('tr');
        const id = row.dataset.id;
        const res = await fetch(`/camisetas/${id}`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': getCsrf() },
            body: new URLSearchParams({ _method: 'DELETE' })
        });
        if (!res.ok) {
            showAlert("Error eliminando (" + res.status + ")", "error");
            return;
        }
        const data = await res.json();
        if (data.message) {
            showAlert(data.message, "success");
            row.remove();
        }
    }

    // TOGGLE ACTIVAR/DESACTIVAR
    if (toggleBtn) {
        const row = toggleBtn.closest('tr');
        const id = row.dataset.id;

        try {
            const res = await fetch(`/camisetas/${id}/toggle`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': getCsrf(),
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();
            if (!res.ok) {
                showAlert(data?.message || "Error al cambiar estado", "error");
                return;
            }

            // actualizar celda estado (usa clase .estado-cell)
            const estadoCell = row.querySelector('.estado-cell');
            if (estadoCell) estadoCell.textContent = data.is_active ? 'Activo' : 'Inactivo';

            // actualizar botón toggle (reemplaza su outerHTML por el nuevo)
            const actionCell = row.querySelector('td:last-child');
            const existingToggle = actionCell.querySelector('.btn-toggle');
            if (existingToggle) {
                existingToggle.outerHTML = toggleButtonHtml(!!data.is_active);
            }

            showAlert(data.message || 'Estado actualizado', 'success');
        } catch (err) {
            showAlert("❌ Error de red al cambiar estado", "error");
        }
    }
});

// 🔥 Escuchar actualización de categorías (desde el CRUD de categorías)
document.addEventListener("category-updated", e => {
    const { id, name } = e.detail || {};
    if (!id) return;
    // Actualiza todas las celdas de categoría que tengan ese ID
    document.querySelectorAll(`[data-category-id="${id}"]`)
        .forEach(td => td.textContent = name);

    // Si el select del formulario tiene esa categoría seleccionada, también cambia su texto visible en la lista
    const opt = Array.from(catSelect.options).find(o => o.value === String(id));
    if (opt) opt.textContent = name;
});
</script>
@endsection