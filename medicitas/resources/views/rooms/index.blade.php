<!DOCTYPE html>
<html lang="en">
<head>
    <title>Rooms Maintenance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Rooms Maintenance (CRUD 3)</h2>
    <a href="{{ route('rooms.create') }}?role=admin" class="btn btn-primary my-3">Add New Room</a>
    <a href="{{ route('home') }}" class="btn btn-secondary my-3">Back to Home</a>
    

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Room Name</th>
                <th>Location / Floor</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rooms as $r)
            <tr>
                <td>{{ $r->name }}</td>
                <td>{{ $r->location }}</td>
                <td>
                    <form action="{{ route('rooms.destroy', $r->id) }}" method="POST">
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