<!DOCTYPE html>
<html lang="en">
<head>
    <title>Appointment Confirmed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5 text-center">
    <div class="card p-5 border-success mx-auto shadow" style="max-width: 500px;">
        <h1 class="text-success">✔ Success!</h1>
        <p class="lead mt-3">Your medical appointment has been successfully recorded.</p>
        
        <div class="bg-light p-3 my-4 rounded text-start">
            <strong>Appointment Ticket:</strong>
            <hr class="my-1">
            <p class="mb-1"><strong>Doctor:</strong> Dr. {{ $appointment->doctor->first_name }} {{ $appointment->doctor->last_name }}</p>
            <p class="mb-1"><strong>Specialty:</strong> {{ $appointment->doctor->specialty->name }}</p>
            <p class="mb-1"><strong>Date:</strong> {{ $appointment->date }}</p>
            <p class="mb-1"><strong>Time:</strong> {{ $appointment->time }}</p>
            <p class="mb-0"><strong>Status:</strong> <span class="badge bg-warning text-dark">{{ $appointment->status }}</span></p>
        </div>

        <a href="{{ route('home') }}" class="btn btn-primary">Go to Home</a>
    </div>
</body>
</html>