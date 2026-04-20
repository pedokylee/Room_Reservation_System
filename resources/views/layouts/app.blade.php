<!DOCTYPE html>
<html lang="en">
@php
    $user = auth()->user();
    $role = $user->role;
    $roleMeta = [
        'admin' => [
            'name' => 'Administrator',
            'eyebrow' => 'Control Center',
            'description' => 'Manage room inventory, approvals, reports, and overall booking health.',
            'icon' => 'fa-shield-halved',
        ],
        'observer' => [
            'name' => 'Observer',
            'eyebrow' => 'Operations Monitor',
            'description' => 'Track schedules, watch live check-ins, and monitor room activity in real time.',
            'icon' => 'fa-binoculars',
        ],
        'user' => [
            'name' => 'Requester',
            'eyebrow' => 'Self-Service Booking',
            'description' => 'Browse rooms, reserve spaces, and keep every booking detail in one place.',
            'icon' => 'fa-calendar-plus',
        ],
    ][$role] ?? [
        'name' => ucfirst($role),
        'eyebrow' => 'Workspace',
        'description' => 'Manage your reservations and room activity.',
        'icon' => 'fa-circle',
    ];
@endphp
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Room Reservation System - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f4f7fb;
            --surface: rgba(255, 255, 255, 0.92);
            --surface-solid: #ffffff;
            --sidebar: #10243f;
            --sidebar-soft: #17355c;
            --brand: #1f5fa9;
            --brand-strong: #123f74;
            --accent: #f08a24;
            --text: #102033;
            --muted: #5f728b;
            --border: #dbe4ef;
            --success: #15803d;
            --success-soft: #dcfce7;
            --warning: #b45309;
            --warning-soft: #fef3c7;
            --danger: #b91c1c;
            --danger-soft: #fee2e2;
            --info: #0f766e;
            --info-soft: #ccfbf1;
            --shadow: 0 22px 50px rgba(16, 32, 51, 0.08);
            --radius-xl: 28px;
            --radius-lg: 20px;
            --radius-md: 14px;
            --sidebar-width: 288px;
            --topbar-height: 76px;
        }

        body.role-admin {
            --sidebar: #10243f;
            --sidebar-soft: #17355c;
            --brand: #1f5fa9;
            --brand-strong: #123f74;
            --accent: #f08a24;
            --hero-a: rgba(31, 95, 169, 0.18);
            --hero-b: rgba(240, 138, 36, 0.16);
        }

        body.role-observer {
            --sidebar: #0b2f2b;
            --sidebar-soft: #154b44;
            --brand: #0f766e;
            --brand-strong: #115e59;
            --accent: #eab308;
            --hero-a: rgba(15, 118, 110, 0.18);
            --hero-b: rgba(234, 179, 8, 0.16);
        }

        body.role-user {
            --sidebar: #1f2a44;
            --sidebar-soft: #2f4774;
            --brand: #3658a6;
            --brand-strong: #243d74;
            --accent: #f97316;
            --hero-a: rgba(54, 88, 166, 0.18);
            --hero-b: rgba(249, 115, 22, 0.14);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(255, 255, 255, 0.95), transparent 38%),
                linear-gradient(180deg, #eef4fb 0%, #f8fafc 100%);
        }

        h1, h2, h3, h4, h5, h6 {
            margin: 0;
            color: var(--text);
        }

        a {
            color: inherit;
        }

        .rrs-layout {
            display: flex;
            min-height: 100vh;
        }

        .rrs-overlay {
            position: fixed;
            inset: 0;
            background: rgba(10, 15, 24, 0.52);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.2s ease;
            z-index: 1040;
        }

        .rrs-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .rrs-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-width);
            background:
                radial-gradient(circle at top left, rgba(255, 255, 255, 0.12), transparent 30%),
                linear-gradient(180deg, var(--sidebar-soft) 0%, var(--sidebar) 100%);
            color: rgba(255, 255, 255, 0.88);
            padding: 26px 18px 22px;
            display: flex;
            flex-direction: column;
            gap: 18px;
            z-index: 1050;
            box-shadow: 22px 0 45px rgba(8, 15, 27, 0.18);
            transition: transform 0.25s ease;
        }

        .rrs-brand {
            padding: 14px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .rrs-brand-head {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .rrs-brand-icon {
            width: 52px;
            height: 52px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--accent), rgba(255, 255, 255, 0.32));
            color: #fff;
            font-size: 1.1rem;
        }

        .rrs-brand-name {
            font-family: 'Fraunces', serif;
            font-size: 1.1rem;
            color: #fff;
        }

        .rrs-brand-sub {
            display: block;
            margin-top: 2px;
            font-size: 0.72rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.6);
        }

        .rrs-role-card {
            margin-top: 14px;
            padding: 14px;
            border-radius: 18px;
            background: rgba(6, 12, 21, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .rrs-role-eyebrow {
            font-size: 0.68rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.6);
        }

        .rrs-role-title {
            margin-top: 6px;
            font-weight: 700;
            color: #fff;
        }

        .rrs-role-copy {
            margin-top: 8px;
            font-size: 0.86rem;
            line-height: 1.55;
            color: rgba(255, 255, 255, 0.74);
        }

        .rrs-nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .rrs-nav-label {
            padding: 0 12px;
            margin-top: 8px;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.46);
        }

        .rrs-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            color: rgba(255, 255, 255, 0.76);
            text-decoration: none;
            transition: transform 0.18s ease, background 0.18s ease, color 0.18s ease;
        }

        .rrs-nav-link i {
            width: 18px;
            text-align: center;
        }

        .rrs-nav-link:hover,
        .rrs-nav-link.active {
            transform: translateX(4px);
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .rrs-user-panel {
            margin-top: auto;
            padding: 14px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .rrs-user-head {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .rrs-avatar {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.24), rgba(255, 255, 255, 0.1));
            font-weight: 800;
            color: #fff;
        }

        .rrs-user-name {
            font-weight: 700;
            color: #fff;
        }

        .rrs-user-role {
            font-size: 0.82rem;
            color: rgba(255, 255, 255, 0.66);
        }

        .rrs-logout-btn {
            width: 100%;
            margin-top: 14px;
            border: 0;
            border-radius: 14px;
            padding: 11px 14px;
            font-weight: 600;
            text-align: left;
            color: rgba(255, 255, 255, 0.84);
            background: rgba(9, 16, 28, 0.2);
            transition: background 0.18s ease, color 0.18s ease;
        }

        .rrs-logout-btn:hover {
            background: rgba(185, 28, 28, 0.22);
            color: #fff;
        }

        .rrs-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            min-width: 0;
        }

        .rrs-topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 0 28px;
            backdrop-filter: blur(14px);
            background: rgba(244, 247, 251, 0.78);
            border-bottom: 1px solid rgba(219, 228, 239, 0.85);
        }

        .rrs-topbar-title {
            font-size: 1.08rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .rrs-topbar-subtitle {
            display: block;
            margin-top: 2px;
            font-size: 0.84rem;
            color: var(--muted);
        }

        .rrs-topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .rrs-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 999px;
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--brand-strong);
            background: rgba(255, 255, 255, 0.86);
            border: 1px solid var(--border);
        }

        .rrs-date-pill {
            color: var(--muted);
            font-weight: 600;
        }

        .rrs-mobile-toggle {
            display: none;
            width: 42px;
            height: 42px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.9);
            color: var(--text);
        }

        .rrs-content {
            padding: 28px;
        }

        .page-hero {
            position: relative;
            overflow: hidden;
            display: grid;
            grid-template-columns: minmax(0, 1.8fr) minmax(220px, 1fr);
            gap: 18px;
            padding: 28px;
            border-radius: var(--radius-xl);
            background:
                radial-gradient(circle at top left, var(--hero-a), transparent 28%),
                radial-gradient(circle at bottom right, var(--hero-b), transparent 32%),
                linear-gradient(135deg, rgba(255, 255, 255, 0.96), rgba(246, 249, 252, 0.94));
            border: 1px solid rgba(219, 228, 239, 0.94);
            box-shadow: var(--shadow);
            margin-bottom: 24px;
        }

        .page-hero::after {
            content: '';
            position: absolute;
            inset: auto -30px -60px auto;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.18), rgba(255, 255, 255, 0));
        }

        .page-eyebrow {
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--brand);
        }

        .page-title {
            margin-top: 10px;
            font-family: 'Fraunces', serif;
            font-size: clamp(1.8rem, 3.8vw, 2.6rem);
            line-height: 1.05;
            letter-spacing: -0.04em;
        }

        .page-copy {
            margin-top: 14px;
            max-width: 60ch;
            color: var(--muted);
            line-height: 1.7;
        }

        .page-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }

        .hero-panel {
            position: relative;
            z-index: 1;
            align-self: stretch;
            display: grid;
            gap: 12px;
        }

        .hero-mini-card {
            padding: 18px;
            border-radius: 20px;
            background: rgba(16, 32, 51, 0.05);
            border: 1px solid rgba(219, 228, 239, 0.92);
        }

        .hero-mini-card strong {
            display: block;
            margin-top: 8px;
            font-size: 1.7rem;
            letter-spacing: -0.04em;
        }

        .hero-mini-card span {
            display: block;
            font-size: 0.84rem;
            color: var(--muted);
        }

        .panel-card,
        .metric-card,
        .soft-card {
            background: var(--surface);
            border: 1px solid rgba(219, 228, 239, 0.96);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
        }

        .panel-card {
            padding: 22px;
        }

        .panel-card + .panel-card {
            margin-top: 20px;
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .panel-title {
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .panel-subtitle {
            display: block;
            margin-top: 4px;
            font-size: 0.85rem;
            color: var(--muted);
        }

        .metric-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .metric-card {
            padding: 20px;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .metric-card:hover,
        .panel-card:hover,
        .soft-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 28px 48px rgba(16, 32, 51, 0.12);
        }

        .metric-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.12em;
        }

        .metric-value {
            margin-top: 12px;
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.05em;
        }

        .metric-note {
            margin-top: 8px;
            font-size: 0.86rem;
            color: var(--muted);
        }

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(280px, 1fr);
            gap: 20px;
        }

        .room-grid,
        .stack-grid {
            display: grid;
            gap: 18px;
        }

        .room-grid {
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        }

        .room-card,
        .soft-card {
            overflow: hidden;
        }

        .room-cover {
            height: 190px;
            background: linear-gradient(135deg, rgba(31, 95, 169, 0.12), rgba(240, 138, 36, 0.14));
            display: grid;
            place-items: center;
            color: var(--brand);
            font-size: 2rem;
        }

        .room-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .room-body {
            padding: 20px;
        }

        .info-chip-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
        }

        .info-chip,
        .status-badge,
        .soft-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .soft-badge,
        .info-chip {
            background: rgba(16, 32, 51, 0.06);
            color: var(--brand-strong);
        }

        .status-badge::before {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-pending {
            background: var(--warning-soft);
            color: var(--warning);
        }

        .status-confirmed {
            background: var(--success-soft);
            color: var(--success);
        }

        .status-checked_in {
            background: var(--info-soft);
            color: var(--info);
        }

        .status-cancelled {
            background: var(--danger-soft);
            color: var(--danger);
        }

        .status-completed {
            background: #e2e8f0;
            color: #475569;
        }

        .table-shell {
            overflow: hidden;
            border-radius: 18px;
            border: 1px solid rgba(219, 228, 239, 0.96);
            background: #fff;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            padding: 15px 16px;
            background: #f7fafc;
            border-bottom: 1px solid var(--border);
            color: var(--muted);
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .table tbody td {
            padding: 16px;
            vertical-align: middle;
            border-color: #ebf0f5;
        }

        .table tbody tr:hover td {
            background: rgba(16, 32, 51, 0.025);
        }

        .compact-meta {
            display: grid;
            gap: 4px;
            color: var(--muted);
            font-size: 0.88rem;
        }

        .muted-copy {
            color: var(--muted);
            line-height: 1.75;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
        }

        .detail-table th,
        .detail-table td {
            padding: 14px 0;
            vertical-align: top;
            border-bottom: 1px solid #ecf1f6;
        }

        .detail-table th {
            width: 180px;
            color: var(--muted);
            font-size: 0.83rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .detail-table tr:last-child th,
        .detail-table tr:last-child td {
            border-bottom: 0;
        }

        .list-stack {
            display: grid;
            gap: 12px;
        }

        .list-item {
            padding: 16px;
            border-radius: 18px;
            border: 1px solid #ebf0f5;
            background: rgba(255, 255, 255, 0.92);
        }

        .empty-state {
            padding: 24px;
            border-radius: 20px;
            border: 1px dashed var(--border);
            background: rgba(248, 250, 252, 0.92);
            text-align: center;
            color: var(--muted);
        }

        .form-card .form-control,
        .form-card .form-select,
        .modal-content .form-control,
        .modal-content .form-select {
            border-radius: 14px;
            padding: 12px 14px;
            border-color: #d4deea;
            box-shadow: none;
        }

        .form-card .form-control:focus,
        .form-card .form-select:focus,
        .modal-content .form-control:focus,
        .modal-content .form-select:focus {
            border-color: rgba(31, 95, 169, 0.42);
            box-shadow: 0 0 0 0.2rem rgba(31, 95, 169, 0.12);
        }

        .form-card label,
        .modal-content label {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .form-helper {
            font-size: 0.82rem;
            color: var(--muted);
        }

        .rrs-alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px 18px;
            border-radius: 18px;
            border: 1px solid transparent;
            margin-bottom: 18px;
        }

        .rrs-alert-success {
            color: var(--success);
            background: var(--success-soft);
            border-color: rgba(21, 128, 61, 0.12);
        }

        .rrs-alert-danger {
            color: var(--danger);
            background: var(--danger-soft);
            border-color: rgba(185, 28, 28, 0.12);
        }

        .pagination {
            margin-top: 18px;
            justify-content: center;
        }

        .page-link {
            color: var(--brand);
            border-color: #d6e2ee;
        }

        .page-item.active .page-link {
            background: var(--brand);
            border-color: var(--brand);
        }

        .btn {
            border-radius: 14px;
            font-weight: 700;
            padding: 0.72rem 1.1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--brand), var(--brand-strong));
            border-color: transparent;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: linear-gradient(135deg, var(--brand-strong), var(--brand-strong));
            border-color: transparent;
        }

        .btn-outline-primary {
            color: var(--brand);
            border-color: rgba(31, 95, 169, 0.22);
        }

        .btn-soft {
            color: var(--brand-strong);
            background: rgba(31, 95, 169, 0.08);
            border: 1px solid rgba(31, 95, 169, 0.08);
        }

        .action-group {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .qr-preview {
            padding: 18px;
            border-radius: 22px;
            background:
                linear-gradient(135deg, rgba(31, 95, 169, 0.08), rgba(240, 138, 36, 0.08)),
                #fff;
            border: 1px solid #e3ebf3;
            text-align: center;
        }

        .qr-preview img {
            width: 100%;
            max-width: 280px;
            margin: 0 auto;
            border-radius: 20px;
            background: #fff;
            padding: 12px;
            box-shadow: 0 18px 40px rgba(16, 32, 51, 0.08);
        }

        .schedule-card {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 16px 18px;
            border-radius: 18px;
            border: 1px solid #ebf0f5;
            background: rgba(255, 255, 255, 0.96);
        }

        .section-spacer {
            margin-top: 22px;
        }

        @media (max-width: 1199.98px) {
            .content-grid,
            .page-hero {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 991.98px) {
            .rrs-sidebar {
                transform: translateX(-100%);
            }

            .rrs-sidebar.open {
                transform: translateX(0);
            }

            .rrs-main {
                margin-left: 0;
            }

            .rrs-mobile-toggle {
                display: inline-grid;
                place-items: center;
            }

            .rrs-topbar {
                padding: 0 18px;
            }

            .rrs-content {
                padding: 18px;
            }

            .page-hero,
            .panel-card,
            .metric-card {
                padding: 20px;
            }
        }

        @media (max-width: 575.98px) {
            .rrs-topbar {
                height: auto;
                padding: 14px 16px;
                align-items: flex-start;
            }

            .rrs-topbar-right {
                width: 100%;
                justify-content: flex-start;
            }

            .rrs-content {
                padding: 16px;
            }

            .page-actions,
            .action-group {
                flex-direction: column;
                align-items: stretch;
            }

            .detail-table th,
            .detail-table td {
                display: block;
                width: 100%;
                padding: 8px 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="role-{{ $role }}">
    <div class="rrs-overlay" id="rrsOverlay" onclick="rrsCloseSidebar()"></div>

    <div class="rrs-layout">
        <aside class="rrs-sidebar" id="rrsSidebar">
            <div class="rrs-brand">
                <div class="rrs-brand-head">
                    <div class="rrs-brand-icon">
                        <i class="fas fa-building-user"></i>
                    </div>
                    <div>
                        <div class="rrs-brand-name">Room Reserve</div>
                        <span class="rrs-brand-sub">Smart Reservation Workspace</span>
                    </div>
                </div>

                <div class="rrs-role-card">
                    <div class="rrs-role-eyebrow">{{ $roleMeta['eyebrow'] }}</div>
                    <div class="rrs-role-title">
                        <i class="fas {{ $roleMeta['icon'] }} me-2"></i>{{ $roleMeta['name'] }}
                    </div>
                    <div class="rrs-role-copy">{{ $roleMeta['description'] }}</div>
                </div>
            </div>

            <nav class="rrs-nav">
                <div class="rrs-nav-label">Workspace</div>
                <a class="rrs-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                <a class="rrs-nav-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}" href="{{ route('rooms.index') }}">
                    <i class="fas fa-door-open"></i>
                    <span>Rooms</span>
                </a>
                <a class="rrs-nav-link {{ request()->routeIs('reservations.*') ? 'active' : '' }}" href="{{ route('reservations.index') }}">
                    <i class="fas fa-calendar-check"></i>
                    <span>Reservations</span>
                </a>

                @if($user->isAdmin())
                    <div class="rrs-nav-label">Admin Tools</div>
                    <a class="rrs-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                        <i class="fas fa-chart-pie"></i>
                        <span>Reports</span>
                    </a>
                @endif

                <div class="rrs-nav-label">Account</div>
                <a class="rrs-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                    <i class="fas fa-user-gear"></i>
                    <span>Profile</span>
                </a>
            </nav>

            <div class="rrs-user-panel">
                <div class="rrs-user-head">
                    <div class="rrs-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                    <div>
                        <div class="rrs-user-name">{{ $user->name }}</div>
                        <div class="rrs-user-role">{{ $roleMeta['name'] }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rrs-logout-btn">
                        <i class="fas fa-right-from-bracket me-2"></i>Sign out
                    </button>
                </form>
            </div>
        </aside>

        <div class="rrs-main">
            <nav class="rrs-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="rrs-mobile-toggle" type="button" onclick="rrsToggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div>
                        <div class="rrs-topbar-title">@yield('title', 'Dashboard')</div>
                        <span class="rrs-topbar-subtitle">{{ $roleMeta['description'] }}</span>
                    </div>
                </div>

                <div class="rrs-topbar-right">
                    <span class="rrs-pill">
                        <i class="fas {{ $roleMeta['icon'] }}"></i>
                        {{ $roleMeta['name'] }}
                    </span>
                    <span class="rrs-pill rrs-date-pill">
                        <i class="fas fa-calendar-day"></i>
                        {{ now()->format('M d, Y') }}
                    </span>
                </div>
            </nav>

            <main class="rrs-content">
                @if(session('success'))
                    <div class="rrs-alert rrs-alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-circle-check mt-1"></i>
                        <div class="flex-grow-1">{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="rrs-alert rrs-alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-triangle-exclamation mt-1"></i>
                        <div class="flex-grow-1">{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="rrs-alert rrs-alert-danger">
                        <i class="fas fa-circle-exclamation mt-1"></i>
                        <div>
                            <strong class="d-block mb-1">Please review the following issues:</strong>
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function rrsToggleSidebar() {
            document.getElementById('rrsSidebar').classList.toggle('open');
            document.getElementById('rrsOverlay').classList.toggle('show');
        }

        function rrsCloseSidebar() {
            document.getElementById('rrsSidebar').classList.remove('open');
            document.getElementById('rrsOverlay').classList.remove('show');
        }

        document.querySelectorAll('.rrs-nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth < 992) {
                    rrsCloseSidebar();
                }
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 992) {
                rrsCloseSidebar();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
