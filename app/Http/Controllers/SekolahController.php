<?php
namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Berita;
use Illuminate\Http\Request;

class SekolahController extends Controller
{
    
     public function index()
     {
        $data = Guru::all();
        $asset = Siswa::all();
        $beritas = Berita::all();
        return view('index', compact('data', 'asset', 'beritas'));
     }
    
    public function create(Request $request)
    {
            return view('guruc');
    }

    public function store(Request $request)
    {
        $request->validate([
        'nog',
        'nama',
        'mapel',
        'jk',
        'stats'
        ]);

    Guru::create($request->all());
    return redirect()->route('sekolah.index')->with('success_guru', 'Data Guru Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(guru $guru)
    {
        //
    }

     public function editGuru($id)
    {
      $data = Guru::find($id);
      //dd ($data);
      return view ('gurud', compact('data'));
    }

    public function updateGuru(Request $request, $id)
    {
      $data = Guru::find($id);
      $data->update($request->all());
      return redirect()->route('sekolah.index')->with('success_guru', 'Data Guru Berhasil Diedit');
    }

    public function guruDelete($id)
    {
        $data = Guru::find($id);
        $data->delete();
        return redirect()->route('sekolah.index')->with('success_guru', 'Data Guru Berhasil Dihapus');
    }
}
