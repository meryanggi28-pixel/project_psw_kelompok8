<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        $kontak = Kontak::first();

        if (!$kontak) {
            $kontak = Kontak::create([
            'alamat' => 'Jalan Pastor Sybrandus Van Rossum, Sangkar Nihuta, Kec. Balige, Toba, Sumatera Utara 22312',
            'email' => 'smabintangtimurb@gmail.com',
            'telepon' => '081337618222',
            'map_iframe' => 'https://www.google.com/maps/embed?pb=...' 
            ]);
        }

        if (auth()->check()) {
            if (auth()->user()->role == 'admin') {
                return view('admin.kontak.index', compact('kontak'));
            }
            return view('guest.kontak.portal', compact('kontak'));
        }
        
        return view('guest.kontak.index', compact('kontak'));
    }

    public function update(Request $request, $id)
    {
        $kontak = Kontak::findOrFail($id);
        $kontak->update($request->all());

        return redirect()->back()->with('success', 'Kontak berhasil diperbarui');
    }
}