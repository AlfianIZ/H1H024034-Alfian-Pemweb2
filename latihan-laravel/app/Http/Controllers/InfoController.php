<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class InfoController extends Controller
{
    public function beranda(): View
    {
        return view('welcome');
    }

    public function salam(): string
    {
        return 'Selamat datang di Pemrograman Web II';
    }

    public function mahasiswa(string $nim): string
    {
        return 'Data mahasiswa dengan NIM '.$nim;
    }

    public function matakuliah(?string $kode = null): string
    {
        if ($kode === null) {
            return 'Menampilkan seluruh matakuliah';
        }

        return 'Menampilkan matakuliah kode '.$kode;
    }

    public function semester(int $angka): string
    {
        return 'Semester ke '.$angka;
    }
}
