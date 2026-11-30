<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Producto</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6">Agregar Nuevo Producto</h1>

        <form action="{{ route('admin.productos.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Nombre del Producto</label>
                <input type="text" name="name" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Categoría</label>
                <select name="category_id" class="w-full border p-2 rounded" required>
                    <option value="">Seleccione una categoría</option>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4 flex gap-4">
                <div class="w-1/2">
                    <label class="block text-gray-700 font-bold mb-2">Precio ($)</label>
                    <input type="number" step="0.01" name="price" class="w-full border p-2 rounded" required>
                </div>
                <div class="mb-4">
    <label class="block text-gray-700 font-bold mb-2">Precio de Oferta (Opcional)</label>
    <input type="number" step="0.01" name="discount_price" value="{{ old('discount_price', $product->discount_price ?? '') }}" class="w-full border border-gray-300 p-2 rounded" placeholder="Ej: 1.00 (Si lo dejas vacío, no hay oferta)">
</div>
                <div class="w-1/2">
                    <label class="block text-gray-700 font-bold mb-2">Stock</label>
                    <input type="number" name="stock" class="w-full border p-2 rounded" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Descripción</label>
                <textarea name="description" class="w-full border p-2 rounded" rows="3"></textarea>
            </div>

            <div class="mb-6">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_active" value="1" checked class="form-checkbox">
                    <span class="ml-2">Producto Activo</span>
                </label>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.productos') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Cancelar</a>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Guardar Producto</button>
            </div>
        </form>
    </div>
</body>
</html>
