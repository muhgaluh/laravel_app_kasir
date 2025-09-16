<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index(){
        $kategori = Kategori::all();
        confirmDelete('Hapus Data', 'Apakah Anda Ingin Menghapus Data Ini?');
        return view('kategori.index', compact('kategori'));
    }

    public function store(Request $request){
        $id = $request->id;
        $request->validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori,'.$id,
            'deskripsi'     => 'required|max:1000|min:10'
        ], [
            'nama_kategori.required' => 'Nama Kategori harus diisi',
            'nama_kategori.unique'   => 'Nama Kategori sudah ada',
            'deskripsi.required'     => 'Deskripsi harus diisi',
            'deskripsi.max'          => 'Deskripsi maksimal 1000 karakter',
            'deskripsi.min'          => 'Deskripsi minimal 10 karakter',
        ]);
        
        Kategori::updateOrCreate(
            [
                'id' => $id
            ],[
                'nama_kategori' => $request->nama_kategori,
                'slug' => Str::slug($request->nama_kategori),
                'deskripsi' => $request->deskripsi,
            ]
            );
        
        toast()->success('Data Berhasil Disimpan');
        return redirect()->route('master-data.kategori.index');
    }

    public function destroy(String $id){
        $kategori = Kategori::findOrFail($id);
        $kategori -> delete();
        toast()->success('Data Berhasil Dihapus');
        return redirect()->route('master-data.kategori.index');
    }
}
