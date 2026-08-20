<?php 
 
namespace App\Http\Controllers; 
 
use App\Models\Siswa; 
use Illuminate\Http\Request; 
 
class SiswaController extends Controller 
{ 
    public function index() 
    { 
        $siswas = Siswa::all(); 
 
        return view('siswa.index', compact('siswas')); 
    } 
 
    public function create() 
    { 
        return view('siswa.create'); 
    } 
 
    public function store(Request $request) 
    { 
        Siswa::create([ 
            'nama' => $request->nama, 
            'kelas' => $request->kelas, 
        ]); 
 
        return redirect('/siswa'); 
    } 
 
    public function edit($id) 
    { 
        $siswa = Siswa::find($id); 
 
        return view('siswa.edit', compact('siswa')); 
    } 
 
    public function update(Request $request, $id) 
    { 
        $siswa = Siswa::find($id); 
 
        $siswa->update([ 
            'nama' => $request->nama, 
            'kelas' => $request->kelas, 
        ]); 
 
        return redirect('/siswa'); 
    } 
 
    public function destroy($id) 
    { 
        Siswa::destroy($id); 
 
        return redirect('/siswa'); 
    } 
} 
 
 



//http://127.0.0.1:8000/siswa
