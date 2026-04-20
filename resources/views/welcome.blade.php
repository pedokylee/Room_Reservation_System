<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Reservation System</title>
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
                radial-gradient(circle at bottom right, rgba(240, 138, 36, 0.14), transparent 28%),
                linear-gradient(180deg, #eff5fb 0%, #f8fafc 100%);
        }

        .hero {
            padding: 72px 0 40px;
        }

        .hero-card,
        .feature-card,
        .role-card {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(219, 228, 239, 0.96);
            border-radius: 28px;
            box-shadow: 0 24px 55px rgba(16, 32, 51, 0.08);
        }

        .hero-card {
            padding: 34px;
        }

        .eyebrow {
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #1f5fa9;
        }

        .display-title {
            margin-top: 14px;
            font-family: 'Fraunces', serif;
            font-size: clamp(2.5rem, 5vw, 4.8rem);
            line-height: 0.98;
            letter-spacing: -0.05em;
        }

        .lead-copy {
            margin-top: 18px;
            max-width: 60ch;
            color: #5f728b;
            line-height: 1.85;
        }

        .cta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 24px;
        }

        .btn {
            border-radius: 14px;
            font-weight: 700;
            padding: 0.85rem 1.2rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1f5fa9, #123f74);
            border: 0;
        }

        .metric-strip {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 14px;
            margin-top: 24px;
        }

        .metric-box {
            padding: 18px;
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(31, 95, 169, 0.08), rgba(240, 138, 36, 0.08));
            border: 1px solid rgba(219, 228, 239, 0.96);
        }

        .metric-box strong {
            display: block;
            font-size: 1.8rem;
            letter-spacing: -0.05em;
        }

        .metric-box span {
            color: #5f728b;
            font-size: 0.9rem;
        }

        .feature-card,
        .role-card {
            padding: 24px;
            height: 100%;
        }

        .feature-icon,
        .role-icon {
            width: 52px;
            height: 52px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            margin-bottom: 16px;
            color: #fff;
            background: linear-gradient(135deg, #1f5fa9, #f08a24);
        }

        .section-title {
            font-family: 'Fraunces', serif;
            letter-spacing: -0.03em;
            margin-bottom: 10px;
        }

        .muted-copy {
            color: #5f728b;
            line-height: 1.75;
        }

        @media (max-width: 767.98px) {
            .hero {
                padding-top: 32px;
            }

            .hero-card,
            .feature-card,
            .role-card {
                padding: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="container py-4 py-lg-5">
        <div class="hero">
            <div class="hero-card">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7">
                        <div class="eyebrow">Room Reservation System</div>
                        <div class="display-title">Reserve rooms with less friction and clearer oversight.</div>
                        <p class="lead-copy">
                            This platform connects room browsing, reservation requests, schedule monitoring, QR-based check-in, and reporting in one responsive system for every user role.
                        </p>
                        <div class="cta-row">
                            @auth
                                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                    <i class="fas fa-arrow-right me-2"></i>Open Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary">
                                    <i class="fas fa-right-to-bracket me-2"></i>Sign In
                                </a>
                                <a href="{{ route('register') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-user-plus me-2"></i>Create Account
                                </a>
                            @endauth
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="metric-strip">
                            <div class="metric-box">
                                <strong>3</strong>
                                <span>User roles with separate workspaces</span>
                            </div>
                            <div class="metric-box">
                                <strong>QR</strong>
                                <span>Check-in ready reservation slips</span>
                            </div>
                            <div class="metric-box">
                                <strong>Live</strong>
                                <span>Availability checks before booking</span>
                            </div>
                            <div class="metric-box">
                                <strong>Responsive</strong>
                                <span>Phone, tablet, laptop, and desktop support</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-layer-group"></i></div>
                    <h3 class="section-title">Connected workflow</h3>
                    <p class="muted-copy">Users can move from room discovery to reservation submission, PDF slip download, and QR check-in without leaving the system flow.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-mobile-screen-button"></i></div>
                    <h3 class="section-title">Device-ready UI</h3>
                    <p class="muted-copy">Pages adapt for narrow mobile screens, touch interactions, large tablets, and wider dashboards used by staff.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-chart-column"></i></div>
                    <h3 class="section-title">Actionable reporting</h3>
                    <p class="muted-copy">Administrators can review room usage trends and export reports while observers keep tabs on operational activity.</p>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-md-4">
                <div class="role-card">
                    <div class="role-icon"><i class="fas fa-shield-halved"></i></div>
                    <h3 class="section-title">Administrator</h3>
                    <p class="muted-copy">Manage rooms, confirm or cancel reservations, review metrics, and export room usage reports.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="role-card">
                    <div class="role-icon"><i class="fas fa-binoculars"></i></div>
                    <h3 class="section-title">Observer</h3>
                    <p class="muted-copy">Monitor upcoming bookings, track check-ins, and stay focused on the live operational schedule.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="role-card">
                    <div class="role-icon"><i class="fas fa-calendar-plus"></i></div>
                    <h3 class="section-title">Requester</h3>
                    <p class="muted-copy">Browse available rooms, create requests, and keep every reservation detail, document, and QR code in one place.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
