<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        // Data profile (bisa nanti diambil dari database)
        $profile = [
            'foto' => 'foto.jpeg',   // nama file di dalam folder public/
            'nama' => 'Muhammad Zidan Rosyid',
            'kelas' => 'C',
            'npm'  => '2317051044'
        ];

        // kirim data ke view
        return view('welcome', compact('profile'));
    }
}
