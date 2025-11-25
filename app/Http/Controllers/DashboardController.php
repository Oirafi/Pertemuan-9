<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $mahasiswa = User::all();
       $hours = date('H');
       $salam = match (true) {
        $hours < 12 => 'Selamat Pagi',
        $hours < 15 => 'Selamat Siang',
        $hours < 18 => 'Selamat Sore',
        default => 'Selamat Malam',
       };
       $accessTime = date('d-m-Y H:i:s');
       return view('dashboard', compact('mahasiswa', 'salam', 'accessTime'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}