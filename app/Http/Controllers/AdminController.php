<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Order;
use App\Models\Insumo;
use App\Models\Category;

class AdminController extends Controller
{
    // ==========================================
    // 1. DASHBOARD
    // ==========================================
    public function index()
    {
        if (Auth::user()->is_admin != 1) {
            return redirect('/tienda')->with('error', 'No tienes permisos de administrador.');
        }

        $productos = Product::count();
        $pedidos   = Order::count();

        return view('dashboard', compact('productos', 'pedidos'));
    }

    // ==========================================
    // 2. PRODUCTOS (CRUD completo)
    // ==========================================
    public function productos()
    {
        $productos = Product::all();
        return view('admin.productos', compact('productos'));
    }

    public function crearProducto()
    {
        $categorias = Category::all();
        return view('admin.productos_crear', compact('categorias'));
    }

    public function guardarProducto(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
        ]);

        // 👇 Unificamos la creación en un solo bloque
        Product::create([
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'description' => $request->description ?? '',
            'price' => $request->price,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'image' => 'https://via.placeholder.com/150',
            'allergens' => $request->allergens ?? null, // Lo agregamos por si acaso
            'discount_price' => $request->discount_price ?: null, // 👈 Lógica de oferta
        ]);

        return redirect()->route('admin.productos')->with('success', 'Producto creado exitosamente.');
    }

    public function editarProducto(Product $product)
    {
        $categorias = Category::all();
        return view('admin.productos_editar', compact('product', 'categorias'));
    }

    public function actualizarProducto(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
        ]);

        // 👇 Unificamos la actualización en un solo bloque
        $product->update([
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'description' => $request->description ?? '',
            'price' => $request->price,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'allergens' => $request->allergens ?? null, // Lo agregamos por si acaso
            'discount_price' => $request->discount_price ?: null, // 👈 Lógica de oferta
        ]);

        return redirect()->route('admin.productos')->with('success', 'Producto actualizado correctamente.');
    }

    public function eliminarProducto(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.productos')->with('success', 'Producto eliminado.');
    }

    // ==========================================
    // 3. INSUMOS
    // ==========================================
    public function insumos()
    {
        $insumos = Insumo::all();
        return view('admin.insumos', compact('insumos'));
    }

    public function crearInsumo()
    {
        return view('admin.insumos_crear');
    }

    public function guardarInsumo(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|numeric',
            'unit' => 'required|string',
            'cost_per_unit' => 'required|numeric',
        ]);

        Insumo::create([
            'name' => $request->name,
            'stock' => $request->stock,
            'unit' => $request->unit,
            'cost_per_unit' => $request->cost_per_unit,
        ]);

        return redirect()->route('admin.insumos')->with('success', 'Insumo creado exitosamente.');
    }

    public function editarInsumo(Insumo $insumo)
    {
        return view('admin.insumos_editar', compact('insumo'));
    }

    public function actualizarInsumo(Request $request, Insumo $insumo)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|numeric',
            'unit' => 'required|string',
            'cost_per_unit' => 'required|numeric',
        ]);

        $insumo->update($request->all());

        return redirect()->route('admin.insumos')->with('success', 'Insumo actualizado correctamente.');
    }

    public function updateStock(Request $request, Product $product)
{
    $data = $request->validate([
        'stock' => 'required|integer|min:0',
    ]);

    $product->update(['stock' => $data['stock']]);

    return back()->with('status', "Stock de {$product->name} actualizado a {$data['stock']}.");
}
    public function eliminarInsumo(Insumo $insumo)
    {
        $insumo->delete();
        return redirect()->route('admin.insumos')->with('success', 'Insumo eliminado.');
    }

    // ==========================================
    // 4. PEDIDOS
    // ==========================================
    public function pedidos()
    {
        $pedidos = Order::all();
        return view('admin.pedidos', compact('pedidos'));
    }
}
