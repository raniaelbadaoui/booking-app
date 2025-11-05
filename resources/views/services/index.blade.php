<!DOCTYPE html>
<html>
<head>
    <title>Services List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Our Services</h1>
        
        <a href="{{ route('services.create') }}" class="btn btn-primary mb-3">
            Add New Service
        </a>

        <div class="row">
            @foreach($services as $service)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        @if($service->image)
    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="img-fluid mb-2" style="max-height: 150px;">
@endif
                        <h5 class="card-title">{{ $service->title }}</h5>
                        <p class="card-text">{{ Str::limit($service->description, 100) }}</p>
                        <p><strong>Duration:</strong> {{ $service->duration }} minutes</p>
                        <p><strong>Price:</strong> ${{ $service->price }}</p>
                        <a href="{{ route('services.edit', $service->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>