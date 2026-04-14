<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    /**
     * Menampilkan halaman utama (Landing Page).
     */
    public function index(): View
    {
        // Mengambil tahun saat ini untuk copyright di footer
        $tahun = date('Y');

        // Opsional: Anda bisa mengirimkan data divisi dari sini 
        // agar lebih dinamis jika nanti menggunakan Database
        $divisi = [
            [
                'nama' => 'PSDM',
                'icon' => 'fas fa-brain',
                'deskripsi' => 'Pengembangan sumber daya dan kualitas anggota HMTI.'
            ],
            [
                'nama' => 'IPTEK',
                'icon' => 'fas fa-code',
                'deskripsi' => 'Pusat riset, teknologi, dan pengembangan skill pemrograman.'
            ],
            [
                'nama' => 'HUMAS',
                'icon' => 'fas fa-bullhorn',
                'deskripsi' => 'Jembatan informasi antara HMTI dengan internal dan eksternal kampus.'
            ]
        ];

        return view('landing_page', compact('tahun', 'divisi'));
    }
}