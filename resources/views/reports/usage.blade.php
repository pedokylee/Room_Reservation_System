@extends('layouts.app')

@section('title', 'Room Usage Report')

@section('content')
    <section class="page-hero">
        <div>
            <div class="page-eyebrow">Usage Analytics</div>
            <h1 class="page-title">Room usage from {{ \Carbon\Carbon::parse($start_date)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($end_date)->format('M d, Y') }}.</h1>
            <p class="page-copy">
                Review total reservations and total hours used for each room, then export the result as a PDF report.
            </p>
        </div>
        <div class="hero-panel">
            <div class="hero-mini-card">
                <span>Rooms in report</span>
                <strong>{{ $stats->count() }}</strong>
            </div>
            <div class="hero-mini-card">
                <span>Total reservations</span>
                <strong>{{ $stats->sum('total_reservations') }}</strong>
            </div>
        </div>
    </section>

    <div class="panel-card">
        <div class="panel-heading">
            <div>
                <div class="panel-title">Room usage statistics</div>
                <span class="panel-subtitle">Date range: {{ \Carbon\Carbon::parse($start_date)->format('F d, Y') }} to {{ \Carbon\Carbon::parse($end_date)->format('F d, Y') }}</span>
            </div>
        </div>

        <div class="table-shell">
            <table class="table">
                <thead>
                    <tr>
                        <th>Room</th>
                        <th>Type</th>
                        <th>Capacity</th>
                        <th>Total Reservations</th>
                        <th>Total Hours Used</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stats as $stat)
                        <tr>
                            <td>{{ $stat->room->name }}</td>
                            <td>{{ ucfirst($stat->room->type) }}</td>
                            <td>{{ $stat->room->capacity }}</td>
                            <td>{{ $stat->total_reservations }}</td>
                            <td>{{ $stat->total_hours }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">No report data is available for the selected period.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="action-group mt-4">
            @if($stats->count() > 0)
                <form method="POST" action="{{ route('reports.export-pdf') }}">
                    @csrf
                    <input type="hidden" name="start_date" value="{{ $start_date }}">
                    <input type="hidden" name="end_date" value="{{ $end_date }}">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-file-arrow-down me-2"></i>Export PDF
                    </button>
                </form>
            @endif
            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back
            </a>
        </div>
    </div>
@endsection
