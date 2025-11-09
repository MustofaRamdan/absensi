<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{

    public function siswaPage(){
        $siswa = Siswa::all();
        return view("siswa.dashboard", compact("siswa"));
    }

    public function tambahSiswaPage(){
        return view("siswa.tambah");
    }

    public function editSiswaPage($id){
        $siswa = Siswa::findOrFail($id);
        return view("siswa.edit", compact("siswa"));
    }

    public function tambahSiswa(Request $request){
        $request->validate([
            'nama' => 'required',
            'kelas' => 'required'
        ]);

        $siswa = new Siswa();
        $siswa->nama = $request->nama;
        $siswa->kelas = $request->kelas;


        $siswa->save();
        return redirect()->route("siswa.page");
    }

    public function editSiswa(Request $request, $id){
        $request->validate([
            'nama' => 'required',
            'kelas' => 'required'
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->nama = $request->nama;
        $siswa->kelas = $request->kelas;
        $siswa->save();
        return redirect()->route("siswa.page");
    }

    public function hapusSiswa($id){
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return redirect()->route("siswa.page");
    }
}
