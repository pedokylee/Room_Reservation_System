<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{


    public function index()
    {
        return view('reports.index');
    }

    public function usage(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $stats = Reservation::getRoomUsageStats($validated['start_date'], $validated['end_date']);
        
        return view('reports.usage', [
            'stats' => $stats,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
        ]);
    }

    public function exportPdf(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $stats = Reservation::getRoomUsageStats($validated['start_date'], $validated['end_date']);
        
        $pdf = PDF::loadView('pdf.room-usage-report', [
            'stats' => $stats,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
        ]);
        
        return $pdf->download('room-usage-report.pdf');
    }
}