<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Http\Request;

class BusController extends Controller
{
    public function index()
    {
        $buses = Bus::all();
        return view('buses.index', compact('buses'));
    }

    public function create()
    {
        return view('buses.create');
    }

    public function store(Request $request)
    {
        Bus::create($request->all());

        return redirect()->route('buses.index')
            ->with('success', 'Data bus berhasil ditambahkan');
    }

    public function edit(Bus $bus)
    {
        return view('buses.edit', compact('bus'));
    }

    public function update(Request $request, Bus $bus)
    {
        $bus->update($request->all());

        return redirect()->route('buses.index')
            ->with('success', 'Data bus berhasil diupdate');
    }

    public function destroy(Bus $bus)
    {
        $bus->delete();

        return redirect()->route('buses.index')
            ->with('success', 'Data bus berhasil dihapus');
    }
}