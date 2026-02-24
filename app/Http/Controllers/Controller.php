<?php

namespace App\Http\Controllers;

abstract class Controller
{
    //
}
public function index() {
return view('welcome_mahasiswa', ['nama' => 'Mahasiswa STMIK IKMI']);
}

