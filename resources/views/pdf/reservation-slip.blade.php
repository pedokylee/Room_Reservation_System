<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reservation Slip</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .content {
            margin: 20px 0;
        }
        .info-row {
            margin: 10px 0;
            padding: 5px;
        }
        .label {
            font-weight: bold;
            width: 150px;
            display: inline-block;
        }
        .qr-code {
            text-align: center;
            margin-top: 30px;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        .status {
            display: inline-block;
            padding: 5px 10px;
            background: #28a745;
            color: white;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Room Reservation System</h2>
        <h3>Reservation Slip</h3>
        <p>Code: {{ $reservation->reservation_code }}</p>
    </div>
    
    <div class="content">
        <div class="info-row">
            <span class="label">Room:</span>
            <span>{{ $reservation->room->name }}</span>
        </div>
        <div class="info-row">
            <span class="label">Room Type:</span>
            <span>{{ ucfirst($reservation->room->type) }}</span>
        </div>
        <div class="info-row">
            <span class="label">Date:</span>
            <span>{{ date('F d, Y', strtotime($reservation->reservation_date)) }}</span>
        </div>
        <div class="info-row">
            <span class="label">Time:</span>
            <span>{{ date('g:i A', strtotime($reservation->start_time)) }} - {{ date('g:i A', strtotime($reservation->end_time)) }}</span>
        </div>
        <div class="info-row">
            <span class="label">Purpose:</span>
            <span>{{ $reservation->purpose }}</span>
        </div>
        <div class="info-row">
            <span class="label">Status:</span>
            <span class="status">{{ ucfirst($reservation->status) }}</span>
        </div>
        <div class="info-row">
            <span class="label">Reserved By:</span>
            <span>{{ $reservation->user->name }}</span>
        </div>
        <div class="info-row">
            <span class="label">Email:</span>
            <span>{{ $reservation->user->email }}</span>
        </div>
    </div>
    
    <div class="footer">
        <p>This is a system-generated slip. Please present this for verification.</p>
        <p>Generated on: {{ date('Y-m-d H:i:s') }}</p>
    </div>
</body>
</html>