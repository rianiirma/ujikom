<?php
namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Resep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResepController extends Controller
{
    public function index()
    {
        $resep = Resep::with('kategori')->get();
        return view('resep.index', compact('resep'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('resep.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori'       => 'required',
            'nama_resep'        => 'required|string|max:255',
            'deskripsi'         => 'required',
            'bahan'             => 'required',
            'langkah'           => 'required',
            'waktu_masak'       => 'required',
            'tingkat_kesulitan' => 'required',
            'gambar'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('resep', 'public');
        }

        Resep::create($data);

        return redirect()->route('resep.index')
            ->with('success', 'Resep berhasil ditambahkan');
    }

    public function show(Resep $resep)
    {
        return view('resep.show', compact('resep'));
    }

    public function edit(Resep $resep)
    {
        $kategoris = Kategori::all();
        return view('resep.edit', compact('resep', 'kategoris'));
    }

    public function update(Request $request, Resep $resep)
    {
        $request->validate([
            'id_kategori'       => 'required',
            'nama_resep'        => 'required|string|max:255',
            'deskripsi'         => 'required',
            'bahan'             => 'required',
            'langkah'           => 'required',
            'waktu_masak'       => 'required',
            'tingkat_kesulitan' => 'required',
            'gambar'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            // hapus gambar lama
            if ($resep->gambar) {
                Storage::disk('public')->delete($resep->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('resep', 'public');
        }

        $resep->update($data);

        return redirect()->route('resep.index')
            ->with('success', 'Resep berhasil diperbarui');
    }

    public function destroy(Resep $resep)
    {
        if ($resep->gambar) {
            Storage::disk('public')->delete($resep->gambar);
        }

        $resep->delete();

        return redirect()->route('resep.index')
            ->with('success', 'Resep berhasil dihapus');
    }
}
