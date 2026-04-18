<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Room Usage Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Room Usage Report</h2>
        <p>Period: {{ date('F d, Y', strtotime($start_date)) }} - {{ date('F d, Y', strtotime($end_date)) }}</p>
        <p>Generated on: {{ date('F d, Y g:i A') }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Room Name</th>
                <th>Room Type</th>
                <th>Capacity</th>
                <th>Total Reservations</th>
                <th>Total Hours Used</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stats as $stat)
            <tr>
                <td>{{ $stat->room->name }}</td>
                <td>{{ ucfirst($stat->room->type) }}</td>
                <td>{{ $stat->room->capacity }}人
                <td>{{ $stat->total_reservations }}人
                <td>{{ $stat->total_hours }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>This report was generated automatically by the Room Reservation System.</p>
    </div>
</body>
</html>