<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\New_;

class GuruController extends Controller
{

    public function guruPage(){
        $guru = Guru::all();

        return view("guru.dashboard", compact("guru"));
    }

    public function tambahGuruPage(){
        return view("guru.tambah");
    }

    public function editGuruPage($id){
        $guru = Guru::findOrFail($id);
        return view("guru.edit", compact("guru"));
    }

    public function tambahGuru(Request $request){
        $request->validate([
            'nip' => 'required|unique:guru,nip',
            'nama' => 'required',
            'password' => 'required'
        ]);

        $guru = new Guru();
        $guru->nip = $request->nip;
        $guru->nama = $request->nama;
        $guru->password = bcrypt($request->password);

        $guru->save();

        return redirect()->route("guru.page");
    }

    public function editGuru(Request $request, $id){

        $guru = Guru::findOrFail($id);

        $request->validate([
            'nip' => 'required|unique:guru,nip,' . $id,
            'nama' => 'required',
        ]);

        $guru->nip = $request->nip;
        $guru->nama = $request->nama;
        if($request->password){
            $guru->password = bcrypt($request->password);
        }

        $guru->save();

        return redirect()->route("guru.page");
    }

    public function hapusGuru($id){
        $guru = Guru::findOrFail($id);
        $guru->delete();
        return redirect()->route("guru.page");
    }
}
