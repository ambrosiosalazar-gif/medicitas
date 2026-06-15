<!DOCTYPE html>
<html lang="en">
<head>
    <title>Book Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="card p-4 shadow-sm mx-auto" style="max-width: 600px;">
        <h2 class="text-primary text-center">Book Your Medical Appointment</h2>
        <p class="text-muted text-center">Main Business Flow</p>
        <hr>
        <form action="{{ route('appointments.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Select Doctor & Specialty</label>
                <select name="doctor_id" class="form-select" required>
                    <option value="">-- Choose --</option>
                    @foreach($doctors as $d)
                        <option value="{{ $d->id }}">Dr. {{ $d->first_name }} {{ $d->last_name }} ({{ $d->specialty->name }})</option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Time</label>
                    <input type="time" name="time" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success w-100 mt-3">Confirm Appointment</button>
            <a href="{{ route('home') }}" class="btn btn-link w-100 text-center mt-2">Cancel</a>
        </form>
    </div>
</body>
</html>