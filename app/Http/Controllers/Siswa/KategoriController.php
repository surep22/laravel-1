<?php
namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Kategori;

class KategoriController extends Controller
{

    public function index()
    {
        $kategoris = Kategori::all();
        return view('siswa.kategori.index', compact('kategoris'));
    }

    public function show(Kategori $kategori)
    {
        return view('siswa.kategori.show', compact('kategori'));
    }

}