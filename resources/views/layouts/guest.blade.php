<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Room Reservation System - @yield('title', 'Access Portal')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #102033;
            background:
                radial-gradient(circle at top left, rgba(31, 95, 169, 0.18), transparent 28%),
                radial-gradient(circle at bottom right, rgba(240, 138, 36, 0.16), transparent 28%),
                linear-gradient(180deg, #eef4fb 0%, #f8fafc 100%);
        }

        .guest-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(320px, 1.1fr) minmax(0, 0.9fr);
        }

        .guest-hero {
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background:
                linear-gradient(180deg, rgba(16, 36, 63, 0.96), rgba(23, 53, 92, 0.94)),
                #10243f;
            color: rgba(255, 255, 255, 0.88);
        }

        .guest-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            width: fit-content;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            font-size: 0.78rem;
        }

        .guest-brand i {
            color: #f08a24;
        }

        .guest-title {
            margin-top: 24px;
            font-family: 'Fraunces', serif;
            font-size: clamp(2.3rem, 5vw, 4.2rem);
            line-height: 0.98;
            letter-spacing: -0.05em;
            color: #fff;
        }

        .guest-copy {
            margin-top: 18px;
            max-width: 52ch;
            font-size: 1rem;
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.74);
        }

        .guest-feature-list {
            display: grid;
            gap: 14px;
            margin-top: 28px;
        }

        .guest-feature {
            padding: 16px 18px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .guest-feature strong {
            display: block;
            color: #fff;
            margin-bottom: 6px;
        }

        .guest-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
        }

        .guest-card {
            width: min(100%, 460px);
            padding: 28px;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(219, 228, 239, 0.96);
            box-shadow: 0 28px 60px rgba(16, 32, 51, 0.12);
        }

        .guest-card h1,
        .guest-card h2,
        .guest-card h3 {
            font-family: 'Fraunces', serif;
            letter-spacing: -0.03em;
        }

        .guest-card .form-control {
            border-radius: 14px;
            padding: 12px 14px;
            border-color: #d4deea;
            box-shadow: none;
        }

        .guest-card .form-control:focus {
            border-color: rgba(31, 95, 169, 0.42);
            box-shadow: 0 0 0 0.2rem rgba(31, 95, 169, 0.12);
        }

        .guest-card label {
            margin-bottom: 8px;
            font-size: 0.85rem;
            font-weight: 700;
            color: #5f728b;
        }

        .guest-card .btn {
            border-radius: 14px;
            padding: 0.8rem 1rem;
            font-weight: 700;
        }

        .guest-card .btn-primary,
        .guest-card .btn-success {
            border: 0;
            background: linear-gradient(135deg, #1f5fa9, #123f74);
        }

        .guest-status {
            padding: 12px 14px;
            border-radius: 16px;
            background: #e0f2fe;
            color: #0c4a6e;
            font-size: 0.9rem;
        }

        .guest-links {
            margin-top: 18px;
            color: #5f728b;
            text-align: center;
        }

        .guest-links a {
            color: #1f5fa9;
            font-weight: 700;
            text-decoration: none;
        }

        .guest-links a:hover {
            text-decoration: underline;
        }

        @media (max-width: 991.98px) {
            .guest-shell {
                grid-template-columns: 1fr;
            }

            .guest-hero {
                padding: 28px 22px;
            }

            .guest-panel {
                padding: 20px 16px 32px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="guest-shell">
        <section class="guest-hero">
            <div class="guest-brand">
                <i class="fas fa-building-user"></i>
                Campus Room Reserve
            </div>
            <div class="guest-title">Book rooms, track schedules, and verify check-ins from one system.</div>
            <div class="guest-copy">
                The reservation workspace keeps room requests organized for administrators, observers, and everyday users with clear schedules, fast approval flow, and QR-ready check-ins.
            </div>

            <div class="guest-feature-list">
                <div class="guest-feature">
                    <strong>Role-based workspace</strong>
                    Separate experiences for administrators, observers, and requesters.
                </div>
                <div class="guest-feature">
                    <strong>Live reservation flow</strong>
                    Check availability, generate slips, and manage status updates without leaving the system.
                </div>
                <div class="guest-feature">
                    <strong>Responsive access</strong>
                    Designed to stay usable on phones, tablets, laptops, and wide desktop screens.
                </div>
            </div>
        </section>

        <section class="guest-panel">
            <div class="guest-card">
                @yield('content')
            </div>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
