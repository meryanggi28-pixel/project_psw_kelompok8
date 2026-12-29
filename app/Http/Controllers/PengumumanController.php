<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumumans = Pengumuman::latest()->get();

        if (auth()->check()) {
            if (auth()->user()->role == 'admin') {
                return view('admin.pengumuman.index', compact('pengumumans'));
            }
            return view('guest.pengumuman.portal', compact('pengumumans'));
        }
        return view('guest.pengumuman.index', compact('pengumumans'));
    }

    public function show($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        return view('guest.pengumuman.show', compact('pengumuman'));
    }

    public function create()
    {
        return view('admin.pengumuman.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required',
            'file_pengumuman' => 'nullable|mimes:pdf,doc,docx,zip|max:5120',
        ]);

        $namaFile = null;

        if ($request->hasFile('file_pengumuman')) {
            $file = $request->file('file_pengumuman');
            $namaFile = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads/pengumuman'), $namaFile);
        }

        Pengumuman::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_path' => $namaFile
        ]);

        return redirect()->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil diterbitkan!');
    }

    public function file($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        if (!$pengumuman->file_path ||
            !File::exists(public_path('uploads/pengumuman/' . $pengumuman->file_path))) {
            abort(404);
        }

        return response()->file(
            public_path('uploads/pengumuman/' . $pengumuman->file_path)
        );
    }

    public function destroy($id)
    {
        $p = Pengumuman::findOrFail($id);

        if ($p->file_path &&
            File::exists(public_path('uploads/pengumuman/' . $p->file_path))) {
            File::delete(public_path('uploads/pengumuman/' . $p->file_path));
        }

        $p->delete();

        return redirect()->back()
            ->with('success', 'Pengumuman berhasil dihapus');
    }
}