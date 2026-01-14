<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        return view('admins.orders');
    }

    public function getOrders()
    {
        return response()->json(Order::latest()->get());
    }
    public function getProducts()
    {
        $products = [
            ['slug' => 'kopi-arabica', 'nama' => 'Kopi Arabica Premium'],
            ['slug' => 'kopi-robusta', 'nama' => 'Kopi Robusta Gayo'],
            ['slug' => 'kopi-luwak', 'nama' => 'Kopi Luwak Asli']
        ];

        return response()->json($products);
    }

    public function create()
    {
        return view('admins.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pemesan' => 'required',
            'nomor_wa' => 'required',
            'email' => 'required|email',
            'nama_produk' => 'required',
            'jumlah' => 'required|integer',
        ]);

        $order = Order::create($validated);
        return response()->json(['message' => 'Pesanan berhasil disimpan!', 'data' => $order]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|uuid',
            'nama_pemesan' => 'required|string',
            'nomor_wa' => 'required',
            'email' => 'required|email',
            'nama_produk' => 'required',
            'jumlah' => 'required|integer',
            'status' => 'required|in:baru,diproses,selesai',
        ]);

        $order = Order::findOrFail($validated['id']);
        $order->update($validated); // Mengupdate semua kolom yang divalidasi

        return response()->json(['message' => 'Data pesanan berhasil diperbarui!', 'data' => $order]);
    }
    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|uuid',
        ]);

        $order = Order::findOrFail($validated['id']);
        $order->delete();

        return response()->json(['message' => 'Pesanan berhasil dihapus!']);
    }
}
