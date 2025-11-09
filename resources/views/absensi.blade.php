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
                            <a href="{{ route("absensi") }}" class="nav-link active">Absensi</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route("guru.page") }}" class="nav-link">Guru</a>
                        </li>
                         <li class="nav-item">
                            <a href="{{ route("siswa.page") }}" class="nav-link">Siswa</a>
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
                <div class="d-flex justify-content-between align-item-end mb-3">
                    <div>
                        <form action="{{ route("absensi.kelas") }}" method="POST">
                            @csrf
                            <div class="d-flex gap-2">

                                <select name="kelas" id="" class="form-select" >
                                    @foreach ( $kelas as $semuaKelas)
                                        <option value="{{ $semuaKelas }}" {{ $semuaKelas == $kelasTerpilih ? 'selected' : '' }}>{{ $semuaKelas }}</option>
                                    @endforeach
                                </select>
                                <input type="date" class="form-control" name="date" value="{{ $date }}" >
                                <button class="btn btn-primary">Pilih</button>
                            </div>
                        </form>
                    </div>
                </div>

                <form action="{{ route("absen.submit") }}" method="post">
                    @csrf
                    <input type="hidden" name="date" id="" value="{{ $date }}">
                    <input type="hidden" name="kelas" id="" value="{{ $kelasTerpilih }}">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Kelas</th>
                            <th scope="col">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswas as $siswa )
                        @php
                            $absen = $absenHariIni->get($siswa->id);
                        @endphp
                        <tr>
                            <td>{{$loop->iteration }}</td>
                            <td>{{ $siswa->nama }}</td>
                            <td>{{$siswa->kelas }}</td>
                            <td>
                                <select name="absensi[{{ $siswa->id }}][keterangan]" class="form-select form-select-sm">

                                    <option value="hadir" @selected($absen && $absen->keterangan == 'hadir')>
                                        Hadir
                                    </option>

                                    <option value="sakit" @selected($absen && $absen->keterangan == 'sakit')>
                                        Sakit
                                    </option>

                                    <option value="izin" @selected($absen && $absen->keterangan == 'izin')>
                                        Izin
                                    </option>

                                    <option value="alpha" @selected($absen && $absen->keterangan == 'alpha')>
                                        Alpha
                                    </option>

                                    <option value="terlambat" @selected($absen && $absen->keterangan == 'terlambat')>
                                        Terlambat
                                    </option>
                                </select>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <button class="btn btn-primary" type="submit">Kirim Absen</button>
            </form>
            </main>

        </div>
    </div>
    <script src="{{ asset('boostrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
