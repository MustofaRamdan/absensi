<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('boostrap/css/bootstrap.min.css') }}">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-3 col-lg-2 d-md-block bg-light vh-100">
                <div class="position-sticky p-3">
                    <h3 class="mb-3">Tes</h3>
                    <ul class="nav nav-pills flex-column">
                        <li class="nav-item">
                            <a href="{{ route("absensi") }}" class="nav-link">Absensi</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route("guru.page") }}" class="nav-link">Guru</a>
                        </li>
                        <li class="nav-item">
                            <a href="" class="nav-link active">Siswa</a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route("logout") }}" method="post">
                                @csrf
                                <button class="btn btn-danger" type="submit">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="col-md-9 col-lg-10 ms-sm-auto p-4">
                <h1>Absensi</h1>
                <div class="d-flex justify-content-between align-items-end mb-3">
                    <div>
                        <a href="{{ route("tambah.siswa.page") }}" class="btn btn-primary">Tambah Data</a>
                    </div>
                </div>

                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Kelas</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswa as $siswas )
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $siswas->nama }}</td>
                            <td>{{ $siswas->kelas }}</td>
                            <td>
                                <a href="{{ route("edit.siswa.page", $siswas->id) }}" class="btn btn-primary btn-sm me-2">Update</a>
                                <form action="{{ route("siswa.hapus", $siswas->id) }}" class="d-inline" method="POST">

                                    @csrf
                                    @method("delete")
                                    <button class="btn btn-danger btn-sm me-2">Hapus</button>
                                </form>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </main>

        </div>
    </div>
    <script src="{{ asset('boostrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
