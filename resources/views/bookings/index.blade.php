<!DOCTYPE html>
<html>
<head>
    <title>Bookings List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>All Bookings</h1>
        
        <a href="{{ route('bookings.create') }}" class="btn btn-primary mb-3">
            Create New Booking
        </a>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                <tr>
                    <td>{{ $booking->service->title }}</td>
                    <td>{{ $booking->date }}</td>
                    <td>{{ $booking->time }}</td>
                    <td>
                        <span class="badge 
                            @if($booking->status == 'confirmed') bg-success
                            @elseif($booking->status == 'cancelled') bg-danger
                            @else bg-warning @endif">
                            {{ $booking->status }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>