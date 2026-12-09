<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

function getKaryaList() {
    if (!session()->has('karya_pplg')) {
        session(['karya_pplg' => [
            [
                'id' => 1,
                'judul' => 'Sistem Informasi Perpustakaan Digital',
                'pembuat' => 'Auliya - XI PPLG 4',
                'kategori' => 'Web Development',
                'deskripsi' => 'Aplikasi peminjaman buku berbasis Laravel dan MySQL.'
            ],
            [
                'id' => 2,
                'judul' => 'Petualangan Si Maung Tasik',
                'pembuat' => 'Tim Gim XI PPLG',
                'kategori' => 'Game Development',
                'deskripsi' => 'Gim edukasi 2D pengenalan budaya lokal Tasikmalaya.'
            ],
        ]]);
    }
    return session('karya_pplg');
}

// Halaman Pengunjung
Route::get('/', function () {
    $karya = getKaryaList();
    return view('pengunjung', compact('karya'));
})->name('pengunjung');

// Halaman Profil Pembuat
Route::get('/pembuat', function () {
    return view('pembuat');
})->name('pembuat');

// Halaman Form Login Admin
Route::get('/login', function () {
    if (session('is_admin_logged_in')) {
        return redirect()->route('admin');
    }
    return view('login');
})->name('login');

// Proses Cek Username & Password Admin
Route::post('/login', function (Request $request) {
    $username = $request->username;
    $password = $request->password;

    if ($username === 'admin' && $password === 'pplgsmkn4') {
        session(['is_admin_logged_in' => true]);
        return redirect()->route('admin')->with('sukses', 'Selamat datang kembali, Admin PPLG!');
    }

    return back()->with('error', 'Username atau Password salah!');
})->name('login.proses');

// Proses Logout Admin
Route::get('/logout', function () {
    session()->forget('is_admin_logged_in');
    return redirect()->route('login')->with('sukses', 'Anda telah keluar dari Panel Admin.');
})->name('logout');

// Halaman Admin (Dilindungi Cek Login)
Route::get('/admin', function () {
    if (!session('is_admin_logged_in')) {
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk mengakses Panel Admin.');
    }
    $karya = getKaryaList();
    return view('admin', compact('karya'));
})->name('admin');

// Proses Tambah Karya
Route::post('/admin/tambah', function (Request $request) {
    if (!session('is_admin_logged_in')) {
        return redirect()->route('login');
    }
    $karya = getKaryaList();
    $karya[] = [
        'id' => time(),
        'judul' => $request->judul,
        'pembuat' => $request->pembuat,
        'kategori' => $request->kategori,
        'deskripsi' => $request->deskripsi,
    ];
    session(['karya_pplg' => $karya]);
    return redirect()->route('admin')->with('sukses', 'Karya berhasil ditambahkan!');
})->name('admin.tambah');

// Proses Hapus Karya
Route::get('/admin/hapus/{id}', function ($id) {
    if (!session('is_admin_logged_in')) {
        return redirect()->route('login');
    }
    $karya = array_filter(getKaryaList(), fn($item) => $item['id'] != $id);
    session(['karya_pplg' => array_values($karya)]);
    return redirect()->route('admin')->with('sukses', 'Karya berhasil dihapus!');
})->name('admin.hapus');
