<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;

class MataKuliahController extends Controller
{
    public function index()
    {
        $daftar_matkul = MataKuliah::semuaData();
        return view('matakuliah_index', compact('daftar_matkul'));
    }

    public function detail($kode)
    {
        $matkul = MataKuliah::cariKode($kode);

        if (!$matkul) {
            abort(404, 'Mata kuliah tidak ditemukan.');
        }

        return view('matakuliah_detail', compact('matkul'));
    }
}