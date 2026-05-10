<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('schedule.route', 'schedule.bus')
            ->where('user_id', Auth::id())
            ->get();

        return view('bookings.index', compact('bookings'));
    }

public function create(Request $request)
{
    $query = Schedule::with('route', 'bus');

    if ($request->asal) {

        $query->whereHas('route', function ($q) use ($request) {

            $q->where(
                'kota_asal',
                'like',
                '%' . $request->asal . '%'
            );

        });

    }

    if ($request->tujuan) {

        $query->whereHas('route', function ($q) use ($request) {

            $q->where(
                'kota_tujuan',
                'like',
                '%' . $request->tujuan . '%'
            );

        });

    }

    if ($request->tanggal) {

        $query->where(
            'tanggal_berangkat',
            $request->tanggal
        );

    }

    $schedules = $query->get();

    $bookedSeats = Booking::pluck('nomor_kursi')->toArray();

    return view('bookings.create', compact(
        'schedules',
        'bookedSeats'
    ));
}

   public function store(Request $request)
{
    $schedule = Schedule::with('route')
        ->find($request->schedule_id);

    $fileName = null;

    if ($request->hasFile('bukti_bayar')) {

        $fileName = time() . '.' .
            $request->bukti_bayar->extension();

        $request->bukti_bayar->move(
            public_path('bukti_bayar'),
            $fileName
        );
        
    }

    

    Booking::create([
        'user_id' => Auth::id(),
        'schedule_id' => $request->schedule_id,
        'nomor_kursi' => $request->nomor_kursi,
        'total_harga' => $schedule->route->harga,
        'status' => 'pending',
        'bukti_bayar' => $fileName
    ]);

    return redirect()->route('bookings.index');
}

public function approve($id)
{
    $booking = Booking::findOrFail($id);

    $booking->status = 'lunas';

    $booking->save();

    return redirect()->back();
}

}