<!DOCTYPE html>
<html lang="en">
<head>
    <title>Create Doctor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Add New Doctor</h2>
    <form action="{{ route('doctors.store') }}" method="POST" class="col-md-6 mt-3">
        @csrf
        <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>License Number</label>
            <input type="text" name="license_number" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Assigned Specialty</label>
            <select name="specialty_id" class="form-control" required>
                <option value="">-- Choose Specialty --</option>
                @foreach($specialties as $s)
                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-success">Register</button>
        <a href="{{ route('doctors.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>