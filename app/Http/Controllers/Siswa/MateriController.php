<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Materi;

class MateriController extends Controller
{
    public function index(Kategori $kategori)
    {
        $materis = Materi::where('kategori_id', $kategori->id)->get();

        return view('siswa.materi.index', compact('kategori', 'materis'));
    }

    public function show(Materi $materi)
    {
        return view('siswa.materi.show', compact('materi'));
    }
}
