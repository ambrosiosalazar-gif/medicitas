<!DOCTYPE html>
<html lang="en">
<head>
    <title>Specialties Maintance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Specialties Maintenance (CRUD)</h2>
    <a href="{{ route('specialties.create') }}?role=admin" class="btn btn-primary my-3">Add New Specialty</a>
    <a href="{{ route('home') }}" class="btn btn-secondary my-3">Back to Home</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($specialties as $s)
            <tr>
                <td>{{ $s->name }}</td>
                <td>{{ $s->description }}</td>
                <td>
                    <form action="{{ route('specialties.destroy', $s->id) }}" method="POST">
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