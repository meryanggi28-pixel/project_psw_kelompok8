<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->get();

        if (auth()->check()) {
            if (auth()->user()->role == 'admin') {
                return view('admin.galeri.index', compact('galeris'));
            }
            return view('guest.galeri.portal', compact('galeris'));
        }
        return view('guest.galeri.index', compact('galeris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imageName = time().'.'.$request->gambar->extension();  
        $request->gambar->move(public_path('images/galeri'), $imageName);

        Galeri::create([
            'judul' => $request->judul,
            'gambar' => $imageName,
        ]);

        return redirect()->back()->with('success', 'Foto berhasil ditambahkan ke galeri');
    }

    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);
        if (File::exists(public_path('images/galeri/' . $galeri->gambar))) {
            File::delete(public_path('images/galeri/' . $galeri->gambar));
        }
        $galeri->delete();
        return redirect()->back()->with('success', 'Foto berhasil dihapus');
    }
}