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
            $totalRooms = Room::count();
            $recentReservations = Reservation::with(['user', 'room'])->latest()->take(5)->get();
            
            return view('dashboard.index', compact('totalReservations', 'pendingReservations', 'totalRooms', 'recentReservations'));
        } 
        elseif ($user->isObserver()) {
            $upcomingReservations = Reservation::with(['user', 'room'])
                ->where('reservation_date', '>=', now()->toDateString())
                ->orderBy('reservation_date')
                ->orderBy('start_time')
                ->take(10)
                ->get();
                
            return view('dashboard.index', compact('upcomingReservations'));
        } 
        else {
            $myReservations = Reservation::with('room')
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
                
            return view('dashboard.index', compact('myReservations'));
        }
    }
}