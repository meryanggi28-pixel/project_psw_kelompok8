<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Pengumuman;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['landingPage']);
    }

    public function landingPage()
    {
        $beritas = Berita::latest()->take(6)->get();
        $pengumumans = Pengumuman::latest()->take(5)->get();
        
        return view('guest.home', compact('beritas', 'pengumumans'));
    }

    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $totalBerita = Berita::count();
            $totalPengumuman = Pengumuman::count();
            $beritaTerbaru = Berita::latest()->take(3)->get();
            return view('admin.dashboard', compact('totalBerita', 'totalPengumuman', 'beritaTerbaru'));
        }

        $beritas = Berita::latest()->take(3)->get(); 
        $pengumumans = Pengumuman::latest()->take(5)->get(); 
        $totalBerita = Berita::count();
        $totalPengumuman = Pengumuman::count();
        
        return view('guest.dashboard', compact('beritas', 'pengumumans', 'totalBerita', 'totalPengumuman'));
    }
}