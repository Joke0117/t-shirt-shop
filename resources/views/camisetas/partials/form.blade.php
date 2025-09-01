
blade
<div class="space-y-4">
    <div>
        <label>Nombre</label>
        <input type="text" name="name" value="{{ old('name', $camiseta->name ?? '') }}" class="w-full border p-2">
    </div>
    <div>
        <label>Equipo</label>
        <input type="text" name="team" value="{{ old('team', $camiseta->team ?? '') }}" class="w-full border p-2">
    </div>
    <div>
        <label>Talla</label>
        <input type="text" name="size" value="{{ old('size', $camiseta->size ?? '') }}" class="w-full border p-2">
    </div>
    <div>
        <label>Descripción</label>
        <textarea name="description" class="w-full border p-2">{{ old('description', $camiseta->description ?? '') }}</textarea>
    </div>
    <div>
        <label>Precio</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $camiseta->price ?? '') }}" class="w-full border p-2">
    </div>
    <div>
        <label>Stock</label>
        <input type="number" name="stock" value="{{ old('stock', $camiseta->stock ?? '') }}" class="w-full border p-2">
    </div>
    <div>
        <label>Imagen</label>
        <input type="file" name="image" class="w-full">
        @if(!empty($camiseta->image_path))
            <img src="{{ asset('storage/'.$camiseta->image_path) }}" width="100" class="mt-2">
        @endif
    </div>
    <div>
        <label><input type="checkbox" name="is_active" value="1" {{ old('is_active', $camiseta->is_active ?? false) ? 'checked' : '' }}> Activo</label>
    </div>
</div>
