<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reservation Slip</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #102033;
            margin: 0;
            padding: 28px;
        }

        .sheet {
            border: 1px solid #dbe4ef;
            border-radius: 16px;
            padding: 24px;
        }

        .header {
            padding-bottom: 16px;
            border-bottom: 2px solid #1f5fa9;
        }

        .eyebrow {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #1f5fa9;
        }

        .title {
            font-size: 28px;
            font-weight: bold;
            margin-top: 10px;
            margin-bottom: 4px;
        }

        .subtitle {
            font-size: 12px;
            color: #5f728b;
        }

        .grid {
            width: 100%;
            margin-top: 22px;
        }

        .grid td {
            vertical-align: top;
            width: 50%;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
        }

        .detail-table th,
        .detail-table td {
            text-align: left;
            padding: 10px 0;
            border-bottom: 1px solid #e5edf6;
        }

        .detail-table th {
            width: 34%;
            font-size: 11px;
            text-transform: uppercase;
            color: #5f728b;
            letter-spacing: 1px;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            background: #dcfce7;
            color: #15803d;
            font-size: 12px;
            font-weight: bold;
        }

        .qr-box {
            margin-left: 24px;
            padding: 18px;
            border-radius: 16px;
            background: #f8fafc;
            border: 1px solid #e5edf6;
            text-align: center;
        }

        .qr-box img {
            width: 180px;
            height: 180px;
            margin: 0 auto 12px;
        }

        .footer {
            margin-top: 24px;
            font-size: 11px;
            color: #5f728b;
            border-top: 1px solid #e5edf6;
            padding-top: 14px;
        }
    </style>
</head>
<body>
    <div class="sheet">
        <div class="header">
            <div class="eyebrow">Room Reservation System</div>
            <div class="title">Reservation Slip</div>
            <div class="subtitle">Reservation code: {{ $reservation->reservation_code }}</div>
        </div>

        <table class="grid" cellspacing="0" cellpadding="0">
            <tr>
                <td>
                    <table class="detail-table">
                        <tr>
                            <th>Room</th>
                            <td>{{ $reservation->room->name }}</td>
                        </tr>
                        <tr>
                            <th>Type</th>
                            <td>{{ ucfirst($reservation->room->type) }}</td>
                        </tr>
                        <tr>
                            <th>Date</th>
                            <td>{{ $reservation->reservation_date->format('F d, Y') }}</td>
                        </tr>
                        <tr>
                            <th>Time</th>
                            <td>{{ date('g:i A', strtotime($reservation->start_time)) }} to {{ date('g:i A', strtotime($reservation->end_time)) }}</td>
                        </tr>
                        <tr>
                            <th>Purpose</th>
                            <td>{{ $reservation->purpose }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td><span class="status">{{ ucfirst(str_replace('_', ' ', $reservation->status)) }}</span></td>
                        </tr>
                        <tr>
                            <th>Reserved By</th>
                            <td>{{ $reservation->user->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $reservation->user->email }}</td>
                        </tr>
                    </table>
                </td>
                <td>
                    <div class="qr-box">
                        @if($reservation->qrcode_path && file_exists(storage_path('app/public/' . $reservation->qrcode_path)))
                            <img src="data:image/svg+xml;base64,{{ base64_encode(file_get_contents(storage_path('app/public/' . $reservation->qrcode_path))) }}" alt="QR Code">
                        @endif
                        <div><strong>QR Check-in</strong></div>
                        <div>Present this code on the reservation date for venue check-in.</div>
                    </div>
                </td>
            </tr>
        </table>

        <div class="footer">
            Generated on {{ now()->format('F d, Y g:i A') }}. Please keep this slip available during room check-in and verification.
        </div>
    </div>
</body>
</html>
