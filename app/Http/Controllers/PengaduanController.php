<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    // Menampilkan form buat pengaduan
    public function create()
    {
        return view('pengaduan.create');
    }

    // Menyimpan pengaduan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'keterangan_masalah' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['isi'] = $validated['keterangan_masalah'];
        $validated['detail_laporan'] = $validated['keterangan_masalah'];

        // Handle foto upload
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('pengaduan', $filename, 'public');
            $validated['foto'] = '/storage/' . $path;
        }

        Pengaduan::create($validated);

        return redirect()->route('pengaduan.list')->with('success', 'Pengaduan berhasil dibuat!');
    }

    // Menampilkan daftar pengaduan siswa
    public function listSiswa()
    {
        $pengaduan = Auth::user()->pengaduan()->latest()->get();
        return view('pengaduan.list_siswa', compact('pengaduan'));
    }

    // Menampilkan detail pengaduan siswa
    public function showSiswa($id)
    {
        $pengaduan = Pengaduan::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('pengaduan.detail_siswa', compact('pengaduan'));
    }

    // Menampilkan daftar pengaduan untuk admin
    public function listAdmin()
    {
        $pengaduan = Pengaduan::with('user')->latest()->get();
        return view('pengaduan.list_admin', compact('pengaduan'));
    }

    // Menampilkan detail pengaduan untuk admin
    public function showAdmin($id)
    {
        $pengaduan = Pengaduan::with('user')->findOrFail($id);
        return view('pengaduan.detail_admin', compact('pengaduan'));
    }

    // Update status pengaduan
    public function updateStatus(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Selesai',
            'tanggapan' => 'required|string',
        ]);

        $pengaduan->update($validated);

        return redirect()->route('pengaduan.detail.admin', $pengaduan->id)->with('success', 'Status pengaduan berhasil diperbarui!');
    }

    // Edit pengaduan (hanya siswa pembuat)
    public function edit($id)
    {
        $pengaduan = Pengaduan::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('pengaduan.edit', compact('pengaduan'));
    }

    // Update pengaduan
    public function update(Request $request, $id)
    {
        $pengaduan = Pengaduan::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'keterangan_masalah' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['isi'] = $validated['keterangan_masalah'];
        $validated['detail_laporan'] = $validated['keterangan_masalah'];

        // Handle foto upload
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($pengaduan->foto) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $pengaduan->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('pengaduan', $filename, 'public');
            $validated['foto'] = '/storage/' . $path;
        }

        $pengaduan->update($validated);

        return redirect()->route('pengaduan.detail.siswa', $pengaduan->id)->with('success', 'Pengaduan berhasil diperbarui!');
    }

    // Delete pengaduan
    public function destroy($id)
    {
        $pengaduan = Pengaduan::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        if ($pengaduan->foto) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $pengaduan->foto));
        }

        $pengaduan->delete();

        return redirect()->route('pengaduan.list')->with('success', 'Pengaduan berhasil dihapus!');
    }
}
