<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = [
            'nama' => 'Muhammad Zidan Rosyid',
            'kelas' => 'C',
            'npm'   => '2317051044',
            'foto'  => 'images/foto.jpeg' 
        ];

        return view('profile', compact('profile'));
    }
}
