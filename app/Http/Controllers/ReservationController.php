<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ReservationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            $reservations = Reservation::with(['user', 'room'])->orderBy('created_at', 'desc')->paginate(15);
        } elseif ($user->isObserver()) {
            $reservations = Reservation::with(['user', 'room'])
                ->where('reservation_date', '>=', now()->toDateString())
                ->orderBy('reservation_date')
                ->orderBy('start_time')
                ->paginate(15);
        } else {
            $reservations = Reservation::with('room')
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        }
        
        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $rooms = Room::active()->get();
        return view('reservations.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'purpose' => 'required|string|min:10',
        ]);

        $room = Room::find($validated['room_id']);
        
        if (!$room->isAvailable($validated['reservation_date'], $validated['start_time'], $validated['end_time'])) {
            return back()->withErrors(['time_slot' => 'This time slot is already booked.'])->withInput();
        }

        $reservation = Reservation::create([
            'reservation_code' => Reservation::generateReservationCode(),
            'user_id' => Auth::id(),
            'room_id' => $validated['room_id'],
            'reservation_date' => $validated['reservation_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'purpose' => $validated['purpose'],
            'status' => Auth::user()->isAdmin() ? 'confirmed' : 'pending',
        ]);

        $message = Auth::user()->isAdmin() 
            ? 'Reservation confirmed and created successfully!' 
            : 'Reservation created successfully! Awaiting admin confirmation.';
        
        return redirect()->route('reservations.index')->with('success', $message);
    }

    public function show(Reservation $reservation)
    {
        $this->authorizeReservation($reservation);
        $reservation->load('user', 'room');
        return view('reservations.show', compact('reservation'));
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:confirmed,cancelled,completed',
            'admin_notes' => 'nullable|string',
        ]);

        $reservation->update($validated);
        
        return back()->with('success', 'Reservation status updated successfully!');
    }

    public function checkin($code)
    {
        $reservation = Reservation::where('reservation_code', $code)->firstOrFail();
        
        if ($reservation->status !== 'confirmed') {
            return redirect()->route('reservations.show', $reservation)
                ->with('error', 'Reservation must be confirmed before check-in.');
        }
        
        if ($reservation->reservation_date !== now()->toDateString()) {
            return redirect()->route('reservations.show', $reservation)
                ->with('error', 'Check-in is only available on the reservation date.');
        }
        
        $reservation->update([
            'status' => 'checked_in',
            'checked_in_at' => now(),
        ]);
        
        return redirect()->route('reservations.show', $reservation)
            ->with('success', 'Checked in successfully!');
    }

    public function downloadPdf(Reservation $reservation)
    {
        $this->authorizeReservation($reservation);
        
        $pdf = PDF::loadView('pdf.reservation-slip', compact('reservation'));
        return $pdf->download('reservation-' . $reservation->reservation_code . '.pdf');
    }

    public function checkAvailability(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        $room = Room::find($validated['room_id']);
        $isAvailable = $room->isAvailable($validated['date'], $validated['start_time'], $validated['end_time']);
        
        return response()->json(['available' => $isAvailable]);
    }

    public function destroy(Reservation $reservation)
    {
        $this->authorizeReservation($reservation);

        if ($reservation->qrcode_path && Storage::exists($reservation->qrcode_path)) {
            Storage::delete($reservation->qrcode_path);
        }

        $reservation->update(['status' => 'cancelled']);

        return redirect()->route('reservations.index')
            ->with('success', 'Reservation cancelled successfully!');

    }

    private function authorizeReservation($reservation)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isObserver() && Auth::id() !== $reservation->user_id) {
            abort(403);
        }
    }
}