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

    <!-- Form Card -->
    <div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Student Admission Form</h5>
    </div>

<div class="card-body">
    
    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- validation errors --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-3">

            <div class="col-md-3">
                <label class="form-label">Name</label>
                <input type="text"
                       class="form-control"
                       name="name"
                       value="{{ old('name', $student->name) }}"
                       required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Email</label>
                <input type="email"
                       class="form-control"
                       name="email"
                       value="{{ old('email', $student->email) }}"
                       required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Subjects</label>
                <input type="text"
                       class="form-control"
                       name="subjects"
                       value="{{ old('subjects', $student->subjects) }}"
                       required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Class</label>
                <input type="text"
                       class="form-control"
                       name="class"
                       value="{{ old('class', $student->class) }}"
                       required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="">Select Status</option>
                    <option value="active" {{ $student->status == 'active' ? 'selected' : '' }}>
                        Active
                    </option>
                    <option value="inactive" {{ $student->status == 'inactive' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>
            </div>

        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </form>
</div>

    </div>
</div>

    <!-- Table Card -->
    <!-- <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Student Records</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Subjects</th>
                        <th>Class</th>
                        <th>Status</th>
                        <th>Admission</th>
                        <th>Created Date</th>
                        <th>Updated Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Rahul Sharma</td>
                        <td>Math, Science</td>
                        <td>10</td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>Yes</td>
                        <td>2025-01-01</td>
                        <td>2025-01-10</td>
                        <td>
                            <button class="btn btn-sm btn-warning">Edit</button>
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Anjali Verma</td>
                        <td>English, History</td>
                        <td>9</td>
                        <td><span class="badge bg-secondary">Inactive</span></td>
                        <td>No</td>
                        <td>2025-01-05</td>
                        <td>2025-01-12</td>
                        <td>
                            <button class="btn btn-sm btn-warning">Edit</button>
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div> -->

    <!-- Bootstrap JS for interactive components -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
