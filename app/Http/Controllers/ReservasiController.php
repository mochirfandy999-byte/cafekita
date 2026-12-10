<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Menu;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservasiController extends Controller
{
    /**
     * Menampilkan daftar reservasi
     */
    public function index()
    {
        $reservasis = Reservasi::with('meja')
            ->latest('tanggal_reservasi')
            ->latest('jam_reservasi')
            ->get();

        $reservasiBatal = $reservasis->where('status', 'dibatalkan')->count();

        return view('reservasis.index', compact('reservasis', 'reservasiBatal'));
    }

    /**
     * Form tambah reservasi
     */
    public function create()
    {
        $mejas = Meja::orderBy('nomor_meja')->get();
        $menus = Menu::orderBy('nama_menu')->get();

        return view('reservasis.create', compact('mejas', 'menus'));
    }

    /**
     * Cek ketersediaan meja berdasarkan tanggal, jam, dan jumlah orang (AJAX)
     */
    public function cekMeja(Request $request)
    {
        $tanggal = $request->query('tanggal');
        $jam = $request->query('jam');
        $jumlahOrang = (int) $request->query('jumlah_orang', 1);

        if (!$tanggal || !$jam) {
            return response()->json([
                'status' => 'waiting_time',
                'data' => [],
            ]);
        }

        $mejas = Meja::orderBy('nomor_meja')->get();

        // Toleransi bentrok: 2 jam sebelum dan 2 jam sesudah jam reservasi
        $jamMulai = Carbon::parse($jam)->subHours(2)->format('H:i:s');
        $jamSelesai = Carbon::parse($jam)->addHours(2)->format('H:i:s');

        $mejaTerbooking = Reservasi::whereDate('tanggal_reservasi', $tanggal)
            ->whereIn('status', ['pending', 'dikonfirmasi'])
            ->whereBetween('jam_reservasi', [$jamMulai, $jamSelesai])
            ->pluck('jam_reservasi', 'meja_id')
            ->toArray();

        $hasil = $mejas->map(function ($meja) use ($mejaTerbooking, $jumlahOrang) {
            $sudahDibooking = array_key_exists($meja->id, $mejaTerbooking);
            $kapasitasKurang = $meja->kapasitas < $jumlahOrang;

            $alasan = null;
            if ($sudahDibooking) {
                $jamBooked = Carbon::parse($mejaTerbooking[$meja->id])->format('H:i');
                $alasan = "Sudah dibooking jam {$jamBooked}";
            } elseif ($kapasitasKurang) {
                $alasan = "Kapasitas maks. {$meja->kapasitas} orang";
            }

            return [
                'id' => $meja->id,
                'nomor_meja' => $meja->nomor_meja,
                'kapasitas' => $meja->kapasitas,
                'tersedia' => !$sudahDibooking && !$kapasitasKurang,
                'alasan' => $alasan,
            ];
        });

        return response()->json([
            'status' => 'ok',
            'data' => $hasil,
        ]);
    }

    /**
     * Simpan reservasi
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'meja_id' => 'required|exists:mejas,id',
            'nama_pelanggan' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'tanggal_reservasi' => 'required|date',
            'jam_reservasi' => 'required',
            'jumlah_orang' => 'required|integer|min:1',
            'status' => 'required|in:pending,dikonfirmasi,selesai,dibatalkan',
            'keterangan' => 'nullable|string',
            'metode_pembayaran' => 'nullable|string|max:50',
            'total_bayar' => 'nullable|numeric|min:0',
            'uang_dibayar' => 'nullable|numeric|min:0',
            'kembalian' => 'nullable|numeric|min:0',
        ], [
            'meja_id.required' => 'Meja wajib dipilih.',
            'meja_id.exists' => 'Meja tidak ditemukan.',
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'tanggal_reservasi.required' => 'Tanggal reservasi wajib diisi.',
            'jam_reservasi.required' => 'Jam reservasi wajib diisi.',
            'jumlah_orang.required' => 'Jumlah orang wajib diisi.',
            'jumlah_orang.min' => 'Jumlah orang minimal 1.',
        ]);

        $meja = Meja::findOrFail($validated['meja_id']);

        // Cek kapasitas meja
        if ($validated['jumlah_orang'] > $meja->kapasitas) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Jumlah orang melebihi kapasitas meja. Kapasitas meja ini hanya ' .
                    $meja->kapasitas .
                    ' orang.'
                );
        }

        // Cek bentrok jadwal pada tanggal & rentang jam yang sama (jika status aktif)
        if (in_array($validated['status'], ['pending', 'dikonfirmasi'])) {
            $jamMulai = Carbon::parse($validated['jam_reservasi'])->subHours(2)->format('H:i:s');
            $jamSelesai = Carbon::parse($validated['jam_reservasi'])->addHours(2)->format('H:i:s');

            $bentrok = Reservasi::where('meja_id', $validated['meja_id'])
                ->whereDate('tanggal_reservasi', $validated['tanggal_reservasi'])
                ->whereIn('status', ['pending', 'dikonfirmasi'])
                ->whereBetween('jam_reservasi', [$jamMulai, $jamSelesai])
                ->exists();

            if ($bentrok) {
                return back()
                    ->withInput()
                    ->with('error', 'Meja tersebut sudah direservasi pada tanggal dan rentang jam yang dipilih.');
            }
        }

        // Buat nomor reservasi otomatis
        $nomorReservasi = 'RSV-' .
            date('YmdHis') .
            '-' .
            random_int(100, 999);

        DB::transaction(function () use ($validated, $nomorReservasi, $meja) {
            Reservasi::create([
                'nomor_reservasi' => $nomorReservasi,
                'meja_id' => $validated['meja_id'],
                'nama_pelanggan' => $validated['nama_pelanggan'],
                'no_hp' => $validated['no_hp'],
                'tanggal_reservasi' => $validated['tanggal_reservasi'],
                'jam_reservasi' => $validated['jam_reservasi'],
                'jumlah_orang' => $validated['jumlah_orang'],
                'status' => $validated['status'],
                'keterangan' => $validated['keterangan'] ?? null,
                'metode_pembayaran' => $validated['metode_pembayaran'] ?? null,
                'total_bayar' => $validated['total_bayar'] ?? 0,
                'uang_dibayar' => $validated['uang_dibayar'] ?? 0,
                'kembalian' => $validated['kembalian'] ?? 0,
            ]);

            // Update status master meja hanya jika reservasinya untuk hari ini
            $isHariIni = Carbon::parse($validated['tanggal_reservasi'])->isToday();
            if ($isHariIni && in_array($validated['status'], ['pending', 'dikonfirmasi'])) {
                $meja->update([
                    'status' => 'reservasi',
                ]);
            }
        });

        return redirect()
            ->route('reservasis.index')
            ->with('success', 'Reservasi berhasil ditambahkan.');
    }

    /**
     * Detail reservasi
     */
    public function show(Reservasi $reservasi)
    {
        $reservasi->load('meja');

        return view('reservasis.show', compact('reservasi'));
    }

    /**
     * Form edit reservasi
     */
    public function edit(Reservasi $reservasi)
    {
        $mejas = Meja::orderBy('nomor_meja')->get();
        $menus = Menu::orderBy('nama_menu')->get();

        return view('reservasis.edit', compact(
            'reservasi',
            'mejas',
            'menus'
        ));
    }

    /**
     * Update reservasi
     */
    public function update(Request $request, Reservasi $reservasi)
    {
        $validated = $request->validate([
            'meja_id' => 'required|exists:mejas,id',
            'nama_pelanggan' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'tanggal_reservasi' => 'required|date',
            'jam_reservasi' => 'required',
            'jumlah_orang' => 'required|integer|min:1',
            'status' => 'required|in:pending,dikonfirmasi,selesai,dibatalkan',
            'keterangan' => 'nullable|string',
            'metode_pembayaran' => 'nullable|string|max:50',
            'total_bayar' => 'nullable|numeric|min:0',
            'uang_dibayar' => 'nullable|numeric|min:0',
            'kembalian' => 'nullable|numeric|min:0',
        ]);

        $mejaBaru = Meja::findOrFail($validated['meja_id']);

        // Cek kapasitas
        if ($validated['jumlah_orang'] > $mejaBaru->kapasitas) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Jumlah orang melebihi kapasitas meja. Kapasitas meja ini hanya ' .
                    $mejaBaru->kapasitas .
                    ' orang.'
                );
        }

        // Cek bentrok jadwal pada tanggal & rentang jam yang sama (abaikan record reservasi ini sendiri)
        if (in_array($validated['status'], ['pending', 'dikonfirmasi'])) {
            $jamMulai = Carbon::parse($validated['jam_reservasi'])->subHours(2)->format('H:i:s');
            $jamSelesai = Carbon::parse($validated['jam_reservasi'])->addHours(2)->format('H:i:s');

            $bentrok = Reservasi::where('meja_id', $validated['meja_id'])
                ->where('id', '!=', $reservasi->id)
                ->whereDate('tanggal_reservasi', $validated['tanggal_reservasi'])
                ->whereIn('status', ['pending', 'dikonfirmasi'])
                ->whereBetween('jam_reservasi', [$jamMulai, $jamSelesai])
                ->exists();

            if ($bentrok) {
                return back()
                    ->withInput()
                    ->with('error', 'Meja tersebut sudah direservasi pada tanggal dan rentang jam yang dipilih.');
            }
        }

        DB::transaction(function () use ($validated, $reservasi, $mejaBaru) {
            $mejaLama = $reservasi->meja;

            $reservasi->update($validated);

            // Jika meja diganti, kembalikan status meja lama jika sebelumnya berstatus reservasi
            if ($mejaLama && $mejaLama->id != $mejaBaru->id && $mejaLama->status === 'reservasi') {
                $mejaLama->update([
                    'status' => 'tersedia',
                ]);
            }

            $isHariIni = Carbon::parse($validated['tanggal_reservasi'])->isToday();

            if ($isHariIni && in_array($validated['status'], ['pending', 'dikonfirmasi'])) {
                $mejaBaru->update([
                    'status' => 'reservasi',
                ]);
            } elseif (in_array($validated['status'], ['selesai', 'dibatalkan']) && $mejaBaru->status === 'reservasi') {
                $mejaBaru->update([
                    'status' => 'tersedia',
                ]);
            }
        });

        return redirect()
            ->route('reservasis.index')
            ->with('success', 'Reservasi berhasil diperbarui.');
    }

    /**
     * Hapus reservasi
     */
    public function destroy(Reservasi $reservasi)
    {
        DB::transaction(function () use ($reservasi) {
            $meja = $reservasi->meja;

            $reservasi->delete();

            if ($meja && $meja->status === 'reservasi') {
                $meja->update([
                    'status' => 'tersedia',
                ]);
            }
        });

        return redirect()
            ->route('reservasis.index')
            ->with('success', 'Reservasi berhasil dihapus.');
    }
}