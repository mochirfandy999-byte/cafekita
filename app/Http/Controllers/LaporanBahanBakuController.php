<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use Illuminate\Http\Request;

class LaporanBahanBakuController extends Controller
{
    /**
     * Menampilkan daftar stok bahan baku untuk diperiksa & dikelola Staff Dapur.
     */
    public function index(Request $request)
    {
        $bahanBakus = BahanBaku::orderBy('id')->get();
        $isKelolaMode = $request->boolean('mode') || session()->has('success') || session()->has('errors');

        return view('laporan.bahan-baku', compact('bahanBakus', 'isKelolaMode'));
    }

    /**
     * Memvalidasi perubahan jumlah stok massal atau penambahan bahan baku baru,
     * lalu menyimpan ke database dan menampilkan pesan sukses verifikasi stok.
     */
    public function store(Request $request)
    {
        // Jika submit berasal dari modal "Tambah Bahan Baku Baru"
        if ($request->boolean('single_create')) {
            $single = $request->validate([
                'nama_bahan' => ['required', 'string', 'max:255'],
                'jumlah' => ['required', 'numeric', 'min:0'],
                'satuan' => ['required', 'string', 'max:50'],
            ], [
                'nama_bahan.required' => 'Nama bahan baku wajib diisi.',
                'jumlah.required' => 'Stok awal wajib diisi.',
                'jumlah.numeric' => 'Stok awal harus berupa angka.',
                'jumlah.min' => 'Stok awal tidak boleh kurang dari 0.',
                'satuan.required' => 'Satuan wajib diisi.',
            ]);

            BahanBaku::updateOrCreate(
                ['nama_bahan' => $single['nama_bahan']],
                [
                    'jumlah' => $single['jumlah'],
                    'satuan' => $single['satuan'],
                ]
            );

            return redirect()
                ->route('laporan.bahan-baku.index', ['mode' => 1])
                ->with('success', "Bahan baku \"{$single['nama_bahan']}\" berhasil ditambahkan dan disimpan. Silakan lihat dan verifikasi ketersediaan stok bahan baku.");
        }

        // Validasi perubahan stok massal / tombol +1
        $validated = $request->validate([
            'added_item_name' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array'],
            'items.*.id' => ['nullable'],
            'items.*.nama_bahan' => ['required', 'string', 'max:255'],
            'items.*.jumlah' => ['required', 'numeric', 'min:0'],
            'items.*.satuan' => ['required', 'string', 'max:50'],
        ], [
            'items.*.jumlah.required' => 'Perubahan jumlah stok wajib diisi.',
            'items.*.jumlah.numeric' => 'Perubahan jumlah stok harus berupa angka.',
            'items.*.jumlah.min' => 'Perubahan jumlah stok tidak boleh kurang dari 0.',
        ]);

        foreach ($validated['items'] as $row) {
            BahanBaku::updateOrCreate(
                ['nama_bahan' => $row['nama_bahan']],
                [
                    'jumlah' => $row['jumlah'],
                    'satuan' => $row['satuan'],
                ]
            );
        }

        $addedItem = $validated['added_item_name'] ?? null;
        $pesanSukses = $addedItem
            ? "Stok {$addedItem} berhasil ditambah +1, divalidasi, dan disimpan. Silakan lihat dan verifikasi ketersediaan stok bahan baku."
            : 'Perubahan stok bahan baku berhasil divalidasi dan disimpan. Silakan lihat dan verifikasi ketersediaan stok bahan baku.';

        return redirect()
            ->route('laporan.bahan-baku.index', ['mode' => 1])
            ->with('success', $pesanSukses);
    }

    /**
     * Memperbarui data bahan baku tertentu (Edit CRUD).
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'numeric', 'min:0'],
            'satuan' => ['required', 'string', 'max:50'],
        ], [
            'nama_bahan.required' => 'Nama bahan baku wajib diisi.',
            'jumlah.required' => 'Stok tersedia wajib diisi.',
            'jumlah.numeric' => 'Stok tersedia harus berupa angka.',
            'jumlah.min' => 'Stok tersedia tidak boleh kurang dari 0.',
            'satuan.required' => 'Satuan wajib diisi.',
        ]);

        $bahanBaku = BahanBaku::findOrFail($id);
        $bahanBaku->update($validated);

        return redirect()
            ->route('laporan.bahan-baku.index', ['mode' => 1])
            ->with('success', "Bahan baku \"{$bahanBaku->nama_bahan}\" berhasil diperbarui. Silakan verifikasi ketersediaan stok.");
    }

    /**
     * Menghapus data bahan baku tertentu (Delete CRUD).
     */
    public function destroy($id)
    {
        $bahanBaku = BahanBaku::findOrFail($id);
        $namaBahan = $bahanBaku->nama_bahan;
        $bahanBaku->delete();

        return redirect()
            ->route('laporan.bahan-baku.index', ['mode' => 1])
            ->with('success', "Bahan baku \"{$namaBahan}\" berhasil dihapus. Silakan verifikasi ketersediaan stok.");
    }
}