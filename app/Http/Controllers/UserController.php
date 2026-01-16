<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;        // Tambahan wajib untuk password
use RealRashid\SweetAlert\Facades\Alert;    // Tambahan wajib untuk alert

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        // Mengirim data $users ke view users/index.blade.php
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Menampilkan form tambah user
        return view('users.tambah');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Memvalidasi inputan
        $this->validate($request, [
            'name'      => 'required',
            'email'     => 'required|email',
            'password'  => 'required',
            'level'     => 'required'
        ]);

        // 2. Insert data ke database
        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password), // Enkripsi password
            'level'     => $request->level,
        ]);

        // 3. Tampilkan notifikasi dan redirect
        Alert::success('Sukses', 'Berhasil Menambahkan User Baru');
        return redirect()->route('pengguna.index');
    }

    /**
     * Display the specified resource.
     * (Method ini jarang dipakai di modul ini, dibiarkan kosong tidak masalah)
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $pengguna)
    {
        // Menampilkan view edit dan mengirim data pengguna yang dipilih
        return view('users.edit', compact('pengguna'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $pengguna)
    {
        // 1. Memvalidasi inputan
        $this->validate($request, [
            'name'      => 'required',
            'email'     => 'required|email',
            'password'  => 'nullable', // Password boleh kosong jika tidak ingin diganti
            'level'     => 'required',
        ]);

        // 2. Update data ke database
        $pengguna->update([
            'name'      => $request->name,
            'email'     => $request->email,
            // Cek: jika password kosong, pakai password lama. Jika ada isi, enkripsi yang baru.
            'password'  => is_null($request->password) ? $pengguna->password : Hash::make($request->password),
            'level'     => $request->level,
        ]);

        // 3. Tampilkan notifikasi dan redirect
        Alert::success('Sukses', 'Berhasil Mengupdate Pengguna');
        return redirect()->route('pengguna.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $pengguna)
    {
        // Menghapus data user
        $pengguna->destroy($pengguna->id);

        Alert::success('Sukses', 'Berhasil Menghapus Pengguna');
        return redirect()->route('pengguna.index');
    }
}
