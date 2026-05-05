<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
        'nis',
        'nama',
        'kelas',
        'jk'
        ]);

    Siswa::create($request->all());
    return redirect()->route('sekolah.index')->with('success_siswa', 'Data Siswa Berhasil Ditambahkan');
    }

    public function create(Request $request)
    {
      return view('siswac');
    }

    public function editSiswa($id)
    {
      $data = Siswa::find($id);
      //dd ($data);
      return view ('siswad', compact('data'));
    }

    public function updateSiswa(Request $request, $id)
    {
      $data = Siswa::find($id);
      $data->update($request->all());
      return redirect()->route('sekolah.index')->with('success_siswa', 'Data Siswa Berhasil Diedit');
    }

    public function siswaDelete($id)
    {
        $data = Siswa::find($id);
        $data->delete();
        return redirect()->route('sekolah.index')->with('success_siswa', 'Data Siswa Berhasil Dihapus');
    }
}

