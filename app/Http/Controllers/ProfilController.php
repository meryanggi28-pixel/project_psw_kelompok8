<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use App\Models\StrukturOrganisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProfilController extends Controller
{
    public function index()
    {
        $profil = Profil::first();
        $strukturs = StrukturOrganisasi::all();

        if (auth()->check()) {
            if (auth()->user()->role == 'admin') {
                return view('admin.profil.index', compact('profil', 'strukturs'));
            }
            return view('guest.profil.portal', compact('profil', 'strukturs'));
        }
        
        return view('guest.profil.index', compact('profil', 'strukturs'));
    }

    public function update(Request $request, $id)
    {
        $profil = Profil::findOrFail($id);
        $request->validate([
            'sejarah' => 'required',
            'visi_misi' => 'required',
            'tugas_tanggung_jawab' => 'required',
        ]);

        $profil->update($request->only(['sejarah', 'visi_misi', 'tugas_tanggung_jawab']));
        return redirect()->back()->with('success', 'Profil berhasil diperbarui');
    }

    public function storeStruktur(Request $request)
    {
        $request->validate([
            'jabatan' => 'required',
            'nama_pengurus' => 'required',
        ]);

        StrukturOrganisasi::create($request->all());
        return redirect()->back()->with('success', 'Data struktur berhasil ditambah');
    }

    public function destroyStruktur($id)
    {
        StrukturOrganisasi::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data struktur berhasil dihapus');
    }
}