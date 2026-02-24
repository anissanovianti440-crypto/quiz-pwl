<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LatihanController extends Controller
{
    public function index()
    {
        // Data mata kuliah yang akan dikirim ke view
        $mataKuliah = [
            'Pemrograman AI',
            'Web Lanjut', 
            'Basis Data',
            'Jaringan Komputer',
            'Pemrograman Mobile',
            'Proyek Perangkat Lunak'
        ];
        
        $nama = 'Mahasiswa STMIK IKMI';

        return view('welcome_mahasiswa', compact('mataKuliah', 'nama'));
        
        // atau bisa juga:
        // return view('welcome_mahasiswa', [
        //     'mataKuliah' => $mataKuliah,
        //     'nama' => $nama
        // ]);
    }
}