<?php

namespace App\Http\Controllers;

class SapaController extends Controller
{
    public function index()
    {
        $nama = 'Anthony Hans Kirana Putra';

        return view('pages.sapa', [
            'nama' => $nama,
        ]);
    }
}