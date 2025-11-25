<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;

class ProfilController extends Controller
{
    public function index()
    {
        $mahasiswa = User::all();
        return view('profil', compact('mahasiswa'));
    }
}