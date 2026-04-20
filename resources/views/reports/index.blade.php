@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <section class="page-hero">
        <div>
            <div class="page-eyebrow">Reporting Workspace</div>
            <h1 class="page-title">Generate room usage insights with a clean export flow.</h1>
            <p class="page-copy">
                Select a date range to review reservation volume and total room usage before exporting the report to PDF.
            </p>
        </div>
        <div class="hero-panel">
            <div class="hero-mini-card">
                <span>Export format</span>
                <strong>PDF</strong>
            </div>
            <div class="hero-mini-card">
                <span>Scope</span>
                <strong>Date Range</strong>
            </div>
        </div>
    </section>

    <div class="panel-card form-card">
        <div class="panel-heading">
            <div>
                <div class="panel-title">Room usage report</div>
                <span class="panel-subtitle">Choose the coverage window for your analytics output.</span>
            </div>
        </div>

        <form method="POST" action="{{ route('reports.usage') }}">
            @csrf
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="start_date" class="form-label">Start date</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" required value="{{ old('start_date') }}">
                </div>
                <div class="col-md-5">
                    <label for="end_date" class="form-label">End date</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" required value="{{ old('end_date') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-chart-column me-2"></i>Generate
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
