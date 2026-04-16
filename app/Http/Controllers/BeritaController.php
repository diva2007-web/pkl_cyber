<?php
namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    // ===== Helper untuk slug unik =====
    private function generateUniqueSlug($judul, $id = null)
    {
        $slug         = Str::slug($judul);
        $originalSlug = $slug;
        $count        = 1;

        while (
            Berita::where('slug', $slug)
            ->when($id, fn($q) => $q->where('id', '!=', $id)) // kalau update, exclude dirinya sendiri
            ->exists()
        ) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }

    // ===== Admin: index =====
    public function index()
    {
        $beritas = Berita::with('kategori')->latest()->paginate(10);
        return view('admin.berita.index', compact('beritas'));
    }

    // ===== Admin: create =====
    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.berita.create', compact('kategoris'));
    }

    // ===== Admin: store =====
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'           => 'required|string|max:255',
            'isi'             => 'required',
            'kategori_id'     => 'nullable|exists:kategoris,id',
            'gambar'          => 'nullable|image|max:5120',
            'tanggal_publish' => 'nullable|date',
        ]);

        $validated['slug'] = $this->generateUniqueSlug($request->judul);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        Berita::create($validated);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan');
    }

    // ===== Admin: edit =====
    public function edit(Berita $berita)
    {
        $kategoris = Kategori::all();
        return view('admin.berita.edit', compact('berita', 'kategoris'));
    }

    // ===== Admin: update =====
    public function update(Request $request, Berita $berita)
    {
        $validated = $request->validate([
            'judul'           => 'required|string|max:255',
            'isi'             => 'required',
            'kategori_id'     => 'nullable|exists:kategoris,id',
            'gambar'          => 'nullable|image|max:5120',
            'tanggal_publish' => 'nullable|date',
        ]);

        $validated['slug'] = $this->generateUniqueSlug($request->judul, $berita->id);

        if ($request->hasFile('gambar')) {
            if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        $berita->update($validated);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui');
    }

    // ===== User: show detail =====
    public function show($id)
    {
        $berita = Berita::findOrFail($id);
        return view('user.berita.show', compact('berita'));
    }

    // ===== User: daftar berita publik =====
    public function publicIndex()
    {
        $beritas = Berita::latest()->paginate(9);
        return view('user.berita.index', compact('beritas'));
    }

    // ===== Admin: delete =====
    public function destroy(Berita $berita)
    {
        if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
            Storage::disk('public')->delete($berita->gambar);
        }

        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus');
    }
}
