<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::latest()->get();

        if (auth()->check()) {
            if (auth()->user()->role == 'admin') {
                return view('admin.berita.index', compact('beritas'));
            }
            return view('guest.berita.portal', compact('beritas'));
        }
        
        return view('guest.berita.index', compact('beritas'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imageName = time() . '.' . $request->gambar->extension();
        $request->gambar->move(public_path('images'), $imageName);

        Berita::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'gambar' => $imageName,
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita Berhasil Dibuat!');
    }

    public function show(string $id)
    {
        $berita = Berita::findOrFail($id);

        if (auth()->check()) {
            if (auth()->user()->role == 'admin') {
                return view('admin.berita.show', compact('berita'));
            }
            return view('guest.berita.show_portal', compact('berita'));
        }

        return view('guest.berita.show', compact('berita'));
    }

    public function edit(string $id)
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, string $id)
    {
        $berita = Berita::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($berita->gambar && File::exists(public_path('images/' . $berita->gambar))) {
                File::delete(public_path('images/' . $berita->gambar));
            }

            $imageName = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('images'), $imageName);
            $berita->gambar = $imageName;
        }

        $berita->judul = $request->judul;
        $berita->isi = $request->isi;
        $berita->save();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diupdate');
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);

        if ($berita->gambar && File::exists(public_path('images/' . $berita->gambar))) {
            File::delete(public_path('images/' . $berita->gambar));
        }

        $berita->delete();
        return redirect()->route('admin.berita.index')->with('success', 'Berita telah dihapus');
    }
}