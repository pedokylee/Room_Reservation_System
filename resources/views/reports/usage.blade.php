@extends('layouts.app')

@section('title', 'Room Usage Report')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Room Usage Statistics</h5>
                <p>Period: {{ date('F d, Y', strtotime($start_date)) }} - {{ date('F d, Y', strtotime($end_date)) }}</p>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Room Name</th>
                                <th>Room Type</th>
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
                                <td colspan="5" class="text-center">No data available for this period.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($stats->count() > 0)
                <div class="mt-3">
                    <form method="POST" action="{{ route('reports.export-pdf') }}" class="d-inline">
                        @csrf
                        <input type="hidden" name="start_date" value="{{ $start_date }}">
                        <input type="hidden" name="end_date" value="{{ $end_date }}">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-file-pdf"></i> Export as PDF
                        </button>
                    </form>
                    <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection