<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reservation Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: #4CAF50;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .content {
            padding: 20px;
            background: #f9f9f9;
        }
        .details {
            background: white;
            padding: 15px;
            margin: 15px 0;
            border-left: 4px solid #4CAF50;
        }
        .footer {
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #666;
        }
        .status {
            display: inline-block;
            padding: 5px 10px;
            background: #4CAF50;
            color: white;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Room Reservation System</h2>
            <h3>Reservation Confirmation</h3>
        </div>
        
        <div class="content">
            <p>Dear {{ $reservation->user->name }},</p>
            
            <p>Your room reservation has been <strong>{{ $reservation->status }}</strong>.</p>
            
            <div class="details">
                <p><strong>Reservation Code:</strong> {{ $reservation->reservation_code }}</p>
                <p><strong>Room:</strong> {{ $reservation->room->name }}</p>
                <p><strong>Date:</strong> {{ date('F d, Y', strtotime($reservation->reservation_date)) }}</p>
                <p><strong>Time:</strong> {{ date('g:i A', strtotime($reservation->start_time)) }} - {{ date('g:i A', strtotime($reservation->end_time)) }}</p>
                <p><strong>Purpose:</strong> {{ $reservation->purpose }}</p>
                <p><strong>Status:</strong> <span class="status">{{ ucfirst($reservation->status) }}</span></p>
            </div>
            
            <p>Please present this email along with your reservation code at the venue.</p>
            
            @if($reservation->status == 'confirmed')
            <p>You can check in using the QR code in your reservation details page.</p>
            @endif
        </div>
        
        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} Room Reservation System. All rights reserved.</p>
        </div>
    </div>
</body>
</html>