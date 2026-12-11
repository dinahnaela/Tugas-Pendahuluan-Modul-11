<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('mahasiswa.form');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required'
        ]);

        session([
            'nama' => $request->nama,
            'nim' => $request->nim
        ]);

        return redirect('/hasil');
    }

    public function hasil()
    {
        return view('mahasiswa.hasil', [
            'nama' => session('nama'),
            'nim' => session('nim')
        ]);
    }
}