@extends('layouts.admin')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container mx-auto py-8 max-w-5xl">
    <h1 class="text-4xl font-extrabold text-gray-800 mb-6">📂 Gestión de Categorías</h1>

    <div id="alert-container" class="hidden mb-4"></div>

    <button id="btn-add" class="bg-gray-200 text-gray-800 font-semibold px-6 py-2 rounded-xl shadow hover:bg-gray-300 transition mb-4">
        ➕ Nueva Categoría
    </button>

    <!-- Formulario -->
    <div id="form-container" class="hidden bg-white shadow-lg rounded-xl p-6 mb-6 border border-gray-200">
        <h2 id="form-title" class="text-2xl font-bold text-gray-800 mb-4">Nueva Categoría</h2>
        <form id="form-category" class="space-y-4">
            @csrf
            <input type="hidden" id="category_id" name="category_id">

            <div>
                <label class="block text-gray-700 font-semibold mb-1">Nombre</label>
                <input type="text" id="name" name="name"
                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                       placeholder="Nombre de la categoría">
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

    <!-- Tabla -->
    <div class="overflow-x-auto">
        <table class="w-full bg-white shadow-lg rounded-xl overflow-hidden">
            <thead class="bg-white">
                <tr class="uppercase text-sm font-semibold text-gray-900">
                    <th class="px-6 py-3 text-left">Nombre</th>
                    <th class="px-6 py-3 text-left">Estado</th>
                    <th class="px-6 py-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody id="categories-table" class="text-gray-700 text-sm">
                @foreach($categories as $cat)
                    <tr data-id="{{ $cat->id }}" class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-3">{{ $cat->name }}</td>
                        <td class="px-6 py-3 estado">
                            {{ $cat->is_active ? 'Activo' : 'Inactivo' }}
                        </td>
                        <td class="px-6 py-3 flex gap-2">
                            <button class="btn-toggle bg-gray-100 text-gray-800 font-medium px-3 py-1 rounded hover:bg-gray-200 transition">
                                {{ $cat->is_active ? 'Desactivar' : 'Activar' }}
                            </button>
                            <button class="btn-edit bg-yellow-100 text-yellow-800 font-medium px-3 py-1 rounded hover:bg-yellow-200 transition">✏️ Editar</button>
                            <button class="btn-delete bg-red-100 text-red-800 font-medium px-3 py-1 rounded hover:bg-red-200 transition">🗑️ Eliminar</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
const formContainer  = document.getElementById('form-container');
const form           = document.getElementById('form-category');
const btnAdd         = document.getElementById('btn-add');
const btnCancel      = document.getElementById('btn-cancel');
const tableBody      = document.getElementById('categories-table');
const alertContainer = document.getElementById('alert-container');
let editingId        = null;

function getCsrf() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function showAlert(message, type = "success") {
    const colors = {
        success: "bg-green-100 text-green-800 border-green-300",
        error:   "bg-red-100 text-red-800 border-red-300",
    };
    alertContainer.className = `mb-4 p-4 rounded-xl border ${colors[type]}`;
    alertContainer.innerHTML = message;
    alertContainer.classList.remove("hidden");
    setTimeout(() => alertContainer.classList.add("hidden"), 4000);
}

// ---------- Abrir formulario ----------
btnAdd.addEventListener('click', () => {
    form.reset();
    editingId = null;
    document.getElementById('form-title').innerText = "Nueva Categoría";
    formContainer.classList.remove('hidden');
    formContainer.scrollIntoView({ behavior: 'smooth' });
});
btnCancel.addEventListener('click', () => formContainer.classList.add('hidden'));

// ---------- Guardar / Editar ----------
form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const csrfToken = getCsrf();
    const url  = editingId ? `/categories/${editingId}` : '/categories';
    const body = new URLSearchParams();
    body.append('name', document.getElementById('name').value.trim());
    if (editingId) body.append('_method', 'PUT');

    try {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body
        });
        const data = await res.json();
        if (!res.ok) return showAlert(data.message || "Error", "error");

        showAlert(data.message, "success");
        const existingRow = tableBody.querySelector(`tr[data-id="${data.category.id}"]`);
        if (existingRow) {
            existingRow.querySelector('td').innerText = data.category.name;
        } else {
            const tr = document.createElement('tr');
            tr.setAttribute('data-id', data.category.id);
            tr.className = "border-b hover:bg-gray-50 transition";
            tr.innerHTML = `
                <td class="px-6 py-3">${data.category.name}</td>
                <td class="px-6 py-3 estado">Activo</td>
                <td class="px-6 py-3 flex gap-2">
                    <button class="btn-toggle bg-gray-100 text-gray-800 font-medium px-3 py-1 rounded hover:bg-gray-200 transition">Desactivar</button>
                    <button class="btn-edit bg-yellow-100 text-yellow-800 font-medium px-3 py-1 rounded hover:bg-yellow-200 transition">✏️ Editar</button>
                    <button class="btn-delete bg-red-100 text-red-800 font-medium px-3 py-1 rounded hover:bg-red-200 transition">🗑️ Eliminar</button>
                </td>`;
            tableBody.appendChild(tr);
        }
        formContainer.classList.add('hidden');
        editingId = null;
        form.reset();
    } catch (err) {
        showAlert("❌ No se pudo contactar al servidor", "error");
    }
});

// ---------- Eventos dinámicos ----------
tableBody.addEventListener('click', async (e) => {
    const row = e.target.closest('tr');
    if (!row) return;
    const id = row.dataset.id;

    // Editar
    if (e.target.classList.contains('btn-edit')) {
        editingId = id;
        document.getElementById('name').value = row.querySelector('td').innerText;
        document.getElementById('form-title').innerText = "Editar Categoría";
        formContainer.classList.remove('hidden');
        formContainer.scrollIntoView({ behavior: 'smooth' });
        return;
    }

    // Eliminar
    if (e.target.classList.contains('btn-delete')) {
        if (!confirm("¿Eliminar categoría?")) return;
        const csrfToken = getCsrf();
        const body = new URLSearchParams();
        body.append('_method', 'DELETE');
        const res = await fetch(`/categories/${id}`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json', 'Content-Type': 'application/x-www-form-urlencoded' },
            body
        });
        const data = await res.json();
        if (!res.ok) return showAlert(data.message || "Error eliminando", "error");
        row.remove();
        return showAlert(data.message, "success");
    }

    // Toggle activar/desactivar
    if (e.target.classList.contains('btn-toggle')) {
        const csrfToken = getCsrf();
        const res = await fetch(`/categories/${id}/toggle`, {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        });
        const data = await res.json();
        if (!res.ok) return showAlert(data.message || "Error cambiando estado", "error");

        // Actualizar estado y botón
        row.querySelector('.estado').textContent = data.is_active ? "Activo" : "Inactivo";
        e.target.textContent = data.is_active ? "Desactivar" : "Activar";
        return showAlert("Estado actualizado", "success");
    }
});
</script>
@endsection