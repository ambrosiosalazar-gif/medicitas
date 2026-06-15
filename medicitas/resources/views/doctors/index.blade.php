<!DOCTYPE html>
<html lang="en">
<head>
    <title>Doctors Maintenance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Doctors Maintenance (CRUD)</h2>
    <a href="{{ route('doctors.create') }}?role=admin" class="btn btn-primary my-3">Add New Doctor</a>
    <a href="{{ route('home') }}" class="btn btn-secondary my-3">Back to Home</a>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Doctor Full Name</th>
                <th>License Number</th>
                <th>Specialty</th> <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($doctors as $d)
            <tr>
                <td>Dr. {{ $d->first_name }} {{ $d->last_name }}</td>
                <td>{{ $d->license_number }}</td>
                <td><span class="badge bg-info text-dark">{{ $d->specialty->name }}</span></td>
                <td>
                    <form action="{{ route('doctors.destroy', $d->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>