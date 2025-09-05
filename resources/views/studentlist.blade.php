<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Student List</title>
</head>
<body>

    <div class="container mt-5">
        <h2 class="mb-4 text-center">Student List</h2>
        <a class="btn btn-primary mb-3" href=" {{ route('home') }} ">Add Student</a>
        <div class="card-body">
               @if(session('success'))
               <div class="alert alert-primary">
                {{session('success')}}
                </div>
               @endif
               @if(session('error'))
               <div class="alert alert-danger">
                {{session('error')}}
                </div>
                @endif
        <table class="table table-bordered table-striped align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>Id</th>
                    <th>Profile Photo</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>
                        <img src="{{ $student->profile_photo }}" alt="Profile Photo" class="rounded-circle" style="height: 50px; width: 50px; object-fit: cover;">
                    </td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                   
                    <td>
                        <a href="{{ route('edit', $student->id) }}" class="btn btn-sm btn-primary me-2">Update</a>
                        <a href="{{ route('delete', $student->id) }}" class="btn btn-sm btn-danger">Delete</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>
