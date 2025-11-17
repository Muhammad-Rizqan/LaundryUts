<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Kostumer;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('kostumer')->latest()->get();
        return view('order.index', compact('orders'));
    }

    public function create()
    {
        $kostumers = Kostumer::all();
        return view('order.create', compact('kostumers'));
    }

    public function store(Request $request)
{
    $request->validate([
        'berat' => 'required|numeric|min:0.1',
        'tanggal_penjemputan' => 'nullable|date',
    ]);

    $kostumer_id = $request->kostumer_id;

    // Jika kostumer baru
    if ($request->filled('nama_baru')) {
        $request->validate([
            'nama_baru' => 'required|string|max:255',
            'telepon_baru' => 'required|string|max:20|unique:kostumers,telepon',
            'alamat_baru' => 'nullable|string',
        ]);

        $kostumer = Kostumer::create([
            'nama' => $request->nama_baru,
            'telepon' => $request->telepon_baru,
            'alamat' => $request->alamat_baru,
        ]);

        $kostumer_id = $kostumer->id;
    } else {
        $request->validate([
            'kostumer_id' => 'required|exists:kostumers,id',
        ]);
    }

    $hargaPerKg = 6000;
    $total = $request->berat * $hargaPerKg;

    Order::create([
        'kostumer_id' => $kostumer_id,
        'berat' => $request->berat,
        'total_harga' => $total,
        'status' => 'baru',
        'tanggal_penjemputan' => $request->tanggal_penjemputan,
    ]);

    return redirect()->route('order.index')->with('success', 'Order berhasil ditambahkan!');
}

    public function edit(Order $order)
    {
        $kostumers = Kostumer::all();
        return view('order.edit', compact('order', 'kostumers'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'kostumer_id' => 'required|exists:kostumers,id',
            'berat' => 'required|numeric|min:0.1',
            'status' => 'required|in:baru,diproses,selesai,diambil',
            'tanggal_penjemputan' => 'nullable|date',
        ]);

        $hargaPerKg = 6000;
        $total = $request->berat * $hargaPerKg;

        $order->update([
            'kostumer_id' => $request->kostumer_id,
            'berat' => $request->berat,
            'total_harga' => $total,
            'status' => $request->status,
            'tanggal_penjemputan' => $request->tanggal_penjemputan,
        ]);

        return redirect()->route('order.index')->with('success', 'Order berhasil diperbarui!');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return back()->with('success', 'Order berhasil dihapus!');
    }
}