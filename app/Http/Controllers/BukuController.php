<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    private function rules(): array
    {
        return [
            'judul'      => 'required|string',
            'penulis'    => 'required|string|max:30',
            'harga'      => 'required|numeric',
            'tgl_terbit' => 'required|date',
            'kategori'   => 'required|in:' . implode(',', Buku::KATEGORI),
            'cover'      => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ];
    }

    public function index()
    {
        $batas = 5;
        $jumlah_buku = Buku::count();
        $total_harga = Buku::sum('harga');
        $data_buku = Buku::orderBy('id', 'desc')->paginate($batas);
        $no = $batas * ($data_buku->currentPage() - 1);

        return view('buku.index', compact('data_buku', 'no', 'jumlah_buku', 'total_harga'));
    }

    public function search(Request $request)
    {
        $batas = 5;
        $cari = $request->kata;
        $data_buku = Buku::where('judul', 'like', '%' . $cari . '%')
                         ->orWhere('penulis', 'like', '%' . $cari . '%')
                         ->paginate($batas)
                         ->appends(['kata' => $cari]);
        $jumlah_buku = $data_buku->total();   // total semua hasil, bukan hanya halaman ini
        $no = $batas * ($data_buku->currentPage() - 1);

        return view('buku.search', compact('jumlah_buku', 'data_buku', 'no', 'cari'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        unset($data['cover']);   // buang objek file, nanti diganti path-nya
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Buku::create($data);

        return redirect()->route('buku.index')->with('pesan', 'Data Buku Berhasil di Simpan');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);
        $data = $request->validate($this->rules());

        unset($data['cover']);
        if ($request->hasFile('cover')) {
            // cover baru diupload: hapus file lama, simpan yang baru
            if ($buku->cover) {
                Storage::disk('public')->delete($buku->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $buku->update($data);

        return redirect()->route('buku.index')->with('pesan', 'Data Buku Berhasil di Update');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->cover) {
            Storage::disk('public')->delete($buku->cover);   // hapus file fisiknya juga
        }
        $buku->delete();

        return redirect()->route('buku.index')->with('pesan', 'Data Buku Berhasil di Hapus');
    }
}