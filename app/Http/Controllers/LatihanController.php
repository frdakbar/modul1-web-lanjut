<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LatihanController extends Controller
{
    public function index() {
    return view('welcome_mahasiswa', [
        'nama' => 'Farid Akbar',
        'semester' => 4,
        'tahun' => '2024/2025',
        'matkul' => [
            'Pemrograman Web Lanjut',
            'Data Mining',
            'Ai Automation',
            'Manajemen Projek Sistem informasi',
            'Bisnis Digital',
            'Interaksi Manusia Dan Komputer'
        ]
    ]);
}

}