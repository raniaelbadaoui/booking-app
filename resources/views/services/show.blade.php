<!DOCTYPE html>
<html>
<head>
    <title>Service Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Service Details</h1>
        
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $service->title }}</h5>
                <p class="card-text">{{ $service->description }}</p>
                <p><strong>Duration:</strong> {{ $service->duration }} minutes</p>
                <p><strong>Price:</strong> ${{ $service->price }}</p>
                
                @if($service->image)
                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="img-fluid" style="max-width: 300px;">
                @endif
                
                <div class="mt-3">
                    <a href="{{ route('services.edit', $service->id) }}" class="btn btn-warning">Edit</a>
                    <a href="{{ route('services.index') }}" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>