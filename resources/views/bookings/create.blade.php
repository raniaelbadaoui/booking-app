<!DOCTYPE html>
<html>
<head>
    <title>Create Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Create New Booking</h1>
        
        <form action="{{ route('bookings.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="service_id" class="form-label">Select Service</label>
                <select class="form-control" id="service_id" name="service_id" required>
                    <option value="">Choose a service...</option>
                    @foreach($services as $service)
                    <option value="{{ $service->id }}">
                        {{ $service->title }} - ${{ $service->price }} ({{ $service->duration }}min)
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="date" class="form-label">Booking Date</label>
                <input type="date" class="form-control" id="date" name="date" required>
            </div>

            <div class="mb-3">
                <label for="time" class="form-label">Booking Time</label>
                <input type="time" class="form-control" id="time" name="time" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-control" id="status" name="status" required>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Create Booking</button>
        </form>
    </div>
</body>
</html>