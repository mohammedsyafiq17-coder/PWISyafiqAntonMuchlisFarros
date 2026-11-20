<?php

namespace App\Http\Controllers;

class SyafiqLaravel extends Controller
{
    public function index()
    {
        $nama = 'Sendy Prayogo';

        return view('pages.sapa', [
            'nama' => $nama,
        ]);
    }
}

