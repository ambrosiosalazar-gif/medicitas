<!DOCTYPE html>
<html lang="en">
<head>
    <title>Create Specialty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Add New Specialty</h2>
    <form action="{{ route('specialties.store') }}" method="POST" class="col-md-6 mt-3">
        @csrf
        <div class="mb-3">
            <label>Specialty Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('specialties.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>