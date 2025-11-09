<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset("boostrap/css/bootstrap.min.css") }}">
</head>
<body>
    <div class="container mt-5" style="max-width: 500px">
        <h3>Login</h3>
        <form action="{{ route("login.submit") }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nip" class="form-label">NIP:</label>
                <input type="number" class="form-control" name="nip">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" class="form-control" name="password">
            </div>
            @if (session('error'))
            <p class="text-danger">{{ session('error') }}</p>
            @endif
                <button type="submit" class="btn btn-success mt-2">Kirim</button>
        </form>
    </div>

<script src="{{ asset("boostrap/js/bootstrap.bundle.min.js") }}"></script>
</body>
</html>
