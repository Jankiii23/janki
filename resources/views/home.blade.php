<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

    <div class="container mt-5">
        <div class="card shadow">

            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">{{ isset($record) ? 'Update Student' : 'Add Student' }}</h4>
            </div>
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
               <form action="{{ isset($record) ? route('update') : route('saveData') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="id" value="{{ $record->id ?? '' }}">
                    <input type="hidden" name="existsing_photo" value="{{ $record->profile_photo ?? '' }}">

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $record->name ?? '' }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $record->email ?? '' }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="file" class="form-label">Profile Photo</label>
                        <input type="file" name="profile_photo" class="form-control">
                       
                    </div>

                    <button type="submit" class="btn btn-success">
                        {{ isset($record) ? 'Update' : 'Submit' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
