<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
// ... otros modelos si los necesitas

class DashboardController extends Controller
{
    public function index()
    {
        // Obtiene datos de ejemplo (ajusta según tus necesidades)
        $productos = Product::count();
        $pedidos = Order::count();

        // Pasa los datos a la vista 'dashboard'
        return view('dashboard', compact('productos', 'pedidos'));
    }
}
