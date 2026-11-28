<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    private static $data_matkul = [
        [
            'kode' => 'IF101',
            'nama' => 'Pemrograman Web',
            'sks' => 3,
            'semester' => 5,
            'kategori' => 'Wajib',
            'dosen' => 'Septa, S.Kom., M.Kom.',
            'deskripsi' => 'Mempelajari konsep arsitektur MVC, penggunaan framework Laravel, pembuatan RESTful API, serta integrasi basis data modern.'
        ],
        [
            'kode' => 'IF102',
            'nama' => 'Jaringan Komputer',
            'sks' => 3,
            'semester' => 5,
            'kategori' => 'Wajib',
            'dosen' => 'Rizki, S.T., M.T.',
            'deskripsi' => 'Mempelajari konsep dasar jaringan komputer, protokol komunikasi, topologi jaringan, serta konfigurasi perangkat jaringan menggunakan simulasi dan praktik langsung.'
        ],
    ];

    public static function semuaData()
    {
        return self::$data_matkul;
    }

    public static function cariKode($kode)
    {
        foreach (self::$data_matkul as $matkul) {
            if ($matkul['kode'] === $kode) {
                return $matkul;
            }
        }

        return null;
    }
}