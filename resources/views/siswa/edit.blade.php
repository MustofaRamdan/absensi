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
        <h3>Tambah Data</h3>
        <form action="{{ route("edit.siswa.submit", $siswa->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama" class="form-label">Nama:</label>
                <input type="text" class="form-control" name="nama" value="{{ $siswa->nama}}">
            </div>
            <div class="mb-3">
                <label for="kelas" class="form-label">Kelas:</label>
                <select name="kelas" id="kelas" class="form-select">
                    <option value="X RPL 1">X RPL 1</option>
                    <option value="X RPL 2">X RPL 2</option>
                    <option value="XI RPL 1">XI RPL 1</option>
                    <option value="XI RPL 2">XI RPL 2</option>
                    <option value="XII RPL 1">XII RPL 1</option>
                    <option value="XII RPL 2">XII RPL 2</option>
                    <option value="X AKL 1">X AKL 1</option>
                    <option value="X AKL 2">X AKL 2</option>
                    <option value="XI AK 1">XI AKL 1</option>
                    <option value="XI AK 2">XI AKL 2</option>
                    <option value="XII AK 1">XII AKL 1</option>
                    <option value="XII AK 2">XII AKL 2</option>
                    <option value="X MP 1">X MP 1</option>
                    <option value="X MP 2">X MP 2</option>
                    <option value="XI MP 1">XI MP 1</option>
                    <option value="XI MP 2">XI MP 2</option>
                    <option value="XII MP 1">XII MP 1</option>
                    <option value="XII MP 2">XII MP 2</option>
                    <option value="X BR 1">X BR 1</option>
                    <option value="X BR 2">X BR 2</option>
                    <option value="XI BR 1">XI BR 1</option>
                    <option value="XI BR 2">XI BR 2</option>
                    <option value="XII BR 1">XII BR 1</option>
                    <option value="XII BR 2">XII BR 2</option>
                </select>
                <button type="submit" class="btn btn-success mt-2">Kirim</button>
            </div>
        </form>
    </div>

<script src="{{ asset("boostrap/js/bootstrap.bundle.min.js") }}"></script>
</body>
</html>
