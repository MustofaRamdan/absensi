<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function index(Request $request){
        $date = $request->input("date", now()->format('Y-m-d'));
        $kelasTerpilih = $request->input("kelas", "X AKL 1");
        $kelas = Siswa::select('kelas')->distinct()->orderby("kelas")->pluck("kelas");
        $siswas = collect();
        $absenHariIni = collect();

        if($kelasTerpilih){
            $siswas = Siswa::where('kelas', $kelasTerpilih)->get();
            $siswaId = $siswas->pluck('id');
            $absenHariIni = Absensi::where("date", $date)->whereIn("id_siswa", $siswaId)->get()->keyBy('id_siswa');
        }

        return view("absensi", compact("date", "siswas", "absenHariIni", "kelasTerpilih", "kelas"));
    }

    public function absen(Request $request){
        $request->validate([
            'date' => 'required|date',
            'absensi' => 'required|array'
        ]);

        $id_guru = 6;

        $date = $request->date;

        foreach ($request->absensi as $id_siswa => $data){
            if(!empty($data["keterangan"])){
                Absensi::updateOrCreate([
                    'id_siswa' => $id_siswa,
                    'date' => $date
                ],[
                    'id_guru' => $id_guru,
                    'keterangan' => $data['keterangan']
                ]);
            }
        }

        return redirect()->route('absensi', compact('date'))->with('success', 'Data Absensi Berhasil Disimpan');
    }
}
