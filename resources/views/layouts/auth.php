<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f5f6fa;">

<div class="d-flex justify-content-center align-items-center vh-100">

    <div class="card p-4" style="width:350px;">
        <h4 class="mb-3 text-center">Login Laundry</h4>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <div class="mb-3">
                <input type="text" name="username" class="form-control" placeholder="Username">
            </div>

            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password">
            </div>

            <button class="btn btn-primary w-100">Login</button>
        </form>
    </div>

</div>

</body>
</html>