<?php

namespace App\Http\Controllers;

class SapaController extends Controller
{
    public function index()
    {
        $nama = 'Danteeee';

        return view('pages.sapa', [
            'nama' => $nama,
        ]);
    }
}