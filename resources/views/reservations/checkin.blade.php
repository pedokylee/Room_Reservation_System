<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Check-in</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,600&display=swap" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(31, 95, 169, 0.16), transparent 28%),
                radial-gradient(circle at bottom right, rgba(240, 138, 36, 0.16), transparent 28%),
                linear-gradient(180deg, #eff5fb 0%, #f8fafc 100%);
            color: #102033;
        }

        .checkin-card {
            width: min(92vw, 720px);
            padding: 30px;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(219, 228, 239, 0.96);
            box-shadow: 0 24px 55px rgba(16, 32, 51, 0.1);
        }

        .checkin-title {
            font-family: 'Fraunces', serif;
            letter-spacing: -0.04em;
        }

        .state-success { color: #15803d; background: #dcfce7; }
        .state-info { color: #0c4a6e; background: #e0f2fe; }
        .state-warning { color: #a16207; background: #fef3c7; }

        .state-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 999px;
            font-weight: 700;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            margin-top: 22px;
        }

        .detail-box {
            padding: 18px;
            border-radius: 20px;
            background: #f8fafc;
            border: 1px solid #e6edf5;
        }

        .detail-box span {
            display: block;
            color: #5f728b;
            font-size: 0.84rem;
            margin-bottom: 6px;
        }

        .detail-box strong {
            display: block;
            letter-spacing: -0.03em;
        }
    </style>
</head>
<body>
    <div class="checkin-card">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
            <div>
                <div class="text-uppercase small fw-bold text-primary">Reservation Check-in</div>
                <h1 class="checkin-title mt-2">{{ $reservation->reservation_code }}</h1>
                <p class="text-muted mb-0">Room {{ $reservation->room->name }} reserved by {{ $reservation->user->name }}.</p>
            </div>
            <div>
                <span class="state-pill state-{{ $state }}">
                    <i class="fas {{ $state === 'success' ? 'fa-circle-check' : ($state === 'info' ? 'fa-circle-info' : 'fa-triangle-exclamation') }}"></i>
                    {{ ucfirst($state) }}
                </span>
            </div>
        </div>

        <div class="mt-4 fs-5 fw-semibold">{{ $message }}</div>

        <div class="detail-grid">
            <div class="detail-box">
                <span>Date</span>
                <strong>{{ $reservation->reservation_date->format('F d, Y') }}</strong>
            </div>
            <div class="detail-box">
                <span>Time</span>
                <strong>{{ date('g:i A', strtotime($reservation->start_time)) }} to {{ date('g:i A', strtotime($reservation->end_time)) }}</strong>
            </div>
            <div class="detail-box">
                <span>Status</span>
                <strong>{{ ucfirst(str_replace('_', ' ', $reservation->status)) }}</strong>
            </div>
        </div>

        <div class="mt-4 d-flex flex-wrap gap-2">
            @auth
                <a href="{{ route('reservations.show', $reservation) }}" class="btn btn-primary">
                    <i class="fas fa-arrow-right me-2"></i>Open Reservation
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">
                    <i class="fas fa-right-to-bracket me-2"></i>Sign In
                </a>
            @endauth
            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Home</a>
        </div>
    </div>
</body>
</html>
