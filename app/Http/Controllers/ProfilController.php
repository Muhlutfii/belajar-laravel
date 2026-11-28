<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index()
    {
        $profil = [
            'nim'      => '231011400782',
            'nama'     => 'Muhammad Lutfi Syabriyan',
            'prodi'    => 'Teknik Informatika',
            'semester' => 7,
            'kampus'   => 'Universitas Pamulang',
        ];

        return view('profil', compact('profil'));
    }
}