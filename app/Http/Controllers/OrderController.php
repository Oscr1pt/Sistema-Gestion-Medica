<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Client;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index()
    {
        // Trae todas las órdenes con cliente y producto
        $orders = Order::with(['client', 'product'])->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $clients = Client::all();
        $products = Product::all();

        return view('orders.create', compact('clients', 'products'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'product_id' => 'required|exists:products,id',
            'descripcion' => 'required|string',
            'monto' => 'required|integer|min:1',
            'cantidad' => 'required|integer|min:1'
        ]);

        try {
            Order::create($request->all());
        } catch (\Exception $e) {
            dd($e->getMessage());
        }


        return redirect()->route('orders.index')
            ->with('success', 'Pedido agregado con éxito.');

    }

    public function show($id): View
    {
        $order = Order::find($id);

        return view('orders.show', compact('order'));
    }


    public function edit(Order $order)
    {
        $clients = Client::all();
        $products = Product::all();
        return view('orders.edit', compact('order', 'clients', 'products'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'product_id' => 'required|exists:products,id',
            'cantidad' => 'required|integer|min:1',
            'monto' => 'required|decimal:2|min:1',
            'descripcion' => 'required|string'
        ]);

        $order->update($data);

        return redirect()->route('orders.index')->with('success', 'Pedido actualizado correctamente.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Pedido eliminado correctamente.');
    }
}
