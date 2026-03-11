<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Admission Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fa;
        }
        .card {
            border-radius: 12px;
        }
        .table th {
            background-color: #f1f3f5;
        }
        .btn {
            padding: 5px 12px;
        }
    </style>
</head>
<body>

<div class="container my-5">

    {{-- flash success message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <a href="{{ route('students.create') }}" class="btn btn-primary" style="margin-bottom: 10px;">Add New Student</a>

    <!-- Form Card -->
    <!-- <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Student Admission Form</h5>
        </div>

        <div class="card-body">
            <form>
                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">ID</label>
                        <input type="text" class="form-control" placeholder="Enter ID">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" placeholder="Enter Name">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Subjects</label>
                        <input type="text" class="form-control" placeholder="Subjects">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Class</label>
                        <input type="text" class="form-control" placeholder="Class">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select class="form-select">
                            <option selected>Select Status</option>
                            <option>Active</option>
                            <option>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Admission</label>
                        <select class="form-select">
                            <option selected>Select</option>
                            <option>Yes</option>
                            <option>No</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Created Date</label>
                        <input type="date" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Updated Date</label>
                        <input type="date" class="form-control">
                    </div>

                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success">Save</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                </div>
            </form>
        </div>
    </div> -->

    <!-- Table Card -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Student Records</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                     <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Class</th>
                <th>Subjects</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->class }}</td>
                    <td>{{ $student->subjects }}</td>
                    <td>
                        <span class="badge bg-{{ $student->status == 'active' ? 'success' : 'danger' }}">
                            {{ ucfirst($student->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure you want to delete this student?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No students found</td>
                </tr>
            @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

    <!-- Bootstrap JS (needed for components like alert dismiss) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
