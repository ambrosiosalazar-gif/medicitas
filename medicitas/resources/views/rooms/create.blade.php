<!DOCTYPE html>
<html lang="en">
<head>
    <title>Create Room</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Add New Medical Room</h2>
    <form action="{{ route('rooms.store') }}" method="POST" class="col-md-6 mt-3">
        @csrf
        <div class="mb-3">
            <label>Room Name / Number</label>
            <input type="text" name="name" class="form-control" placeholder="e.g., Room 204" required>
        </div>
        <div class="mb-3">
            <label>Location</label>
            <input type="text" name="location" class="form-control" placeholder="e.g., 2nd Floor - Wing A" required>
        </div>
        <button type="submit" class="btn btn-success">Save Room</button>
        <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>