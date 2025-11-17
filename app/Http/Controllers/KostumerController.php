<?php

namespace App\Http\Controllers;

use App\Models\Kostumer;
use Illuminate\Http\Request;

class KostumerController extends Controller
{
    public function index()
    {
        $kostumers = Kostumer::latest()->get();
        return view('kostumers.index', compact('kostumers'));
    }

    public function create()
    {
        return view('kostumers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'required|string|max:20|unique:kostumers',
            'alamat' => 'nullable|string',
        ]);

        Kostumer::create($request->all());

        return redirect()->route('kostumers.index')->with('success', 'Kostumer berhasil ditambahkan!');
    }

    public function edit(Kostumer $kostumer)
    {
        return view('kostumers.edit', compact('kostumer'));
    }

    public function update(Request $request, Kostumer $kostumer)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'required|string|max:20|unique:kostumers,telepon,' . $kostumer->id,
            'alamat' => 'nullable|string',
        ]);

        $kostumer->update($request->all());

        return redirect()->route('kostumers.index')->with('success', 'Kostumer berhasil diperbarui!');
    }

    public function destroy(Kostumer $kostumer)
    {
        $kostumer->delete();
        return back()->with('success', 'Kostumer berhasil dihapus!');
    }
}