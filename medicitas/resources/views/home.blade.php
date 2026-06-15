<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicitas - Medical Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">🏥 Medicitas S.A.</a>
            <div>
                <a href="{{ route('specialties.index') }}?role=admin" class="btn btn-sm btn-lightme-1">CRUD Specialties</a>
                <a href="{{ route('doctors.index') }}?role=admin" class="btn btn-sm btn-light me-1">CRUD Doctors</a>
                <a href="{{ route('rooms.index') }}?role=admin" class="btn btn-sm btn-light me-3">CRUD Rooms</a>
                
                <a href="{{ route('appointments.create') }}" class="btn btn-sm btn-warning fw-bold">Book Appointment</a>
            </div>
        </div>
    </nav>

    <div class="container text-center py-5">
        <div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
            <h1 class="display-5 fw-bold text-dark">Welcome to Medicitas Portal</h1>
            <p class="col-md-8 fs-4 mx-auto text-muted mt-3">
                Comprehensive system to manage medical specialties, doctors, rooms, and schedule clinical appointments easily.
            </p>
            <div class="mt-4">
                <a href="{{ route('appointments.create') }}" class="btn btn-lg btn-success px-5">Book an Appointment Now</a>
            </div>
        </div>
    </div>
</body>
</html>