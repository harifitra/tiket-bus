<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Bus;
use App\Models\Route;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with('bus', 'route')->get();

        return view('schedules.index', compact('schedules'));
    }

    public function create()
    {
        $buses = Bus::all();
        $routes = Route::all();

        return view('schedules.create', compact('buses', 'routes'));
    }

   public function store(Request $request)
{
    $request->validate([
        'bus_id' => 'required',
        'route_id' => 'required',
        'tanggal_berangkat' => 'required',
        'jam_berangkat' => 'required',
        'jam_tiba' => 'required',
    ]);

    Schedule::create([
        'bus_id' => $request->bus_id,
        'route_id' => $request->route_id,
        'tanggal_berangkat' => $request->tanggal_berangkat,
        'jam_berangkat' => $request->jam_berangkat,
        'jam_tiba' => $request->jam_tiba,
    ]);

    return redirect()->route('schedules.index');
}

    public function edit(Schedule $schedule)
    {
        $buses = Bus::all();
        $routes = Route::all();

        return view('schedules.edit', compact('schedule', 'buses', 'routes'));
    }

   public function update(Request $request, Schedule $schedule)
{
    $request->validate([
        'bus_id' => 'required',
        'route_id' => 'required',
        'tanggal_berangkat' => 'required',
        'jam_berangkat' => 'required',
        'jam_tiba' => 'required',
    ]);

    $schedule->update([
        'bus_id' => $request->bus_id,
        'route_id' => $request->route_id,
        'tanggal_berangkat' => $request->tanggal_berangkat,
        'jam_berangkat' => $request->jam_berangkat,
        'jam_tiba' => $request->jam_tiba,
    ]);

    return redirect()->route('schedules.index');
}

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return redirect()->route('schedules.index');
    }

    public function userIndex(Request $request)
{
    $query = Schedule::with('route', 'bus');

    if ($request->asal) {
        $query->whereHas('route', function ($q) use ($request) {
            $q->where('kota_asal', 'like', '%' . $request->asal . '%');
        });
    }

    if ($request->tujuan) {
        $query->whereHas('route', function ($q) use ($request) {
            $q->where('kota_tujuan', 'like', '%' . $request->tujuan . '%');
        });
    }

    if ($request->tanggal) {
        $query->where('tanggal_berangkat', $request->tanggal);
    }

    $schedules = $query->get();

    return view('user.schedules.index', compact('schedules'));
}
}

