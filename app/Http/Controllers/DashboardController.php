<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\Booking;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalBus' => Bus::count(),
            'totalRoute' => Route::count(),
            'totalSchedule' => Schedule::count(),
            'totalBooking' => Booking::count(),
            'totalUser' => User::count(),
        ]);
    }
}