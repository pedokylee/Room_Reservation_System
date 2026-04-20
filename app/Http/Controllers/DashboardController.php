<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            $totalReservations = Reservation::count();
            $pendingReservations = Reservation::where('status', 'pending')->count();
            $todayReservations = Reservation::whereDate('reservation_date', now()->toDateString())->count();
            $totalRooms = Room::count();
            $recentReservations = Reservation::with(['user', 'room'])->latest()->take(5)->get();
            $activeRooms = Room::active()->count();
            
            return view('dashboard.index', compact('totalReservations', 'pendingReservations', 'todayReservations', 'totalRooms', 'activeRooms', 'recentReservations'));
        } 
        elseif ($user->isObserver()) {
            $upcomingReservations = Reservation::with(['user', 'room'])
                ->where('reservation_date', '>=', now()->toDateString())
                ->orderBy('reservation_date')
                ->orderBy('start_time')
                ->take(10)
                ->get();

            $todayReservations = Reservation::whereDate('reservation_date', now()->toDateString())->count();
            $checkedInToday = Reservation::whereDate('reservation_date', now()->toDateString())
                ->where('status', 'checked_in')
                ->count();
                
            return view('dashboard.index', compact('upcomingReservations', 'todayReservations', 'checkedInToday'));
        } 
        else {
            $myReservations = Reservation::with('room')
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            $upcomingCount = Reservation::where('user_id', $user->id)
                ->where('reservation_date', '>=', now()->toDateString())
                ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                ->count();
            $pendingCount = Reservation::where('user_id', $user->id)
                ->where('status', 'pending')
                ->count();
                
            return view('dashboard.index', compact('myReservations', 'upcomingCount', 'pendingCount'));
        }
    }
}
