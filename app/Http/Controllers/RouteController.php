<?php

namespace App\Http\Controllers;

use App\Models\Route;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function index()
    {
        $routes = Route::all();
        return view('routes.index', compact('routes'));
    }

    public function create()
    {
        return view('routes.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'kota_asal' => 'required',
        'kota_tujuan' => 'required',
        'jarak_km' => 'required|numeric',
        'harga' => 'required|numeric',
    ]);

    Route::create([
        'kota_asal' => $request->kota_asal,
        'kota_tujuan' => $request->kota_tujuan,
        'jarak_km' => $request->jarak_km,
        'harga' => $request->harga,
    ]);

    return redirect()->route('routes.index')
        ->with('success', 'Rute berhasil ditambahkan');
}

    public function edit(Route $route)
    {
        return view('routes.edit', compact('route'));
    }

   public function update(Request $request, Route $route)
{
    $request->validate([
        'kota_asal' => 'required',
        'kota_tujuan' => 'required',
        'jarak_km' => 'required|numeric',
        'harga' => 'required|numeric',
    ]);

    $route->update([
        'kota_asal' => $request->kota_asal,
        'kota_tujuan' => $request->kota_tujuan,
        'jarak_km' => $request->jarak_km,
        'harga' => $request->harga,
    ]);

    return redirect()->route('routes.index')
        ->with('success', 'Rute berhasil diupdate');
}

    public function destroy(Route $route)
    {
        $route->delete();

        return redirect()->route('routes.index')
            ->with('success', 'Rute berhasil dihapus');
    }
}