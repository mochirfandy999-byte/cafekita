@extends('layouts.app')

@section('content')
    @php
        $now = now()->format('Y-m-d H:i:s');

        $fallbackBahanBakus = collect([
            (object) ['id' => null, 'nama_bahan' => 'Sirup Strawberry', 'jumlah' => 0, 'satuan' => 'Botol', 'updated_at' => $now],
            (object) ['id' => null, 'nama_bahan' => 'Air Soda', 'jumlah' => 0, 'satuan' => 'Kaleng', 'updated_at' => $now],
            (object) ['id' => null, 'nama_bahan' => 'Bubuk Coklat', 'jumlah' => 0, 'satuan' => 'kg', 'updated_at' => $now],
            (object) ['id' => null, 'nama_bahan' => 'Bubuk Matcha', 'jumlah' => 0, 'satuan' => 'kg', 'updated_at' => $now],
            (object) [
                'id' => null,
                'nama_bahan' => 'Susu Cair Full Cream (Coklat & Matcha)',
                'jumlah' => 0,
                'satuan' => 'Liter',
                'updated_at' => $now,
            ],
            (object) [
                'id' => null,
                'nama_bahan' => 'Gula Pasir / Cair (Coklat & Matcha)',
                'jumlah' => 0,
                'satuan' => 'kg',
                'updated_at' => $now,
            ],
            (object) ['id' => null, 'nama_bahan' => 'Sosis', 'jumlah' => 0, 'satuan' => 'Pcs', 'updated_at' => $now],
            (object) ['id' => null, 'nama_bahan' => 'Nugget Ayam', 'jumlah' => 0, 'satuan' => 'Pcs', 'updated_at' => $now],
            (object) ['id' => null, 'nama_bahan' => 'Dimsum Ayam', 'jumlah' => 0, 'satuan' => 'Pcs', 'updated_at' => $now],
            (object) ['id' => null, 'nama_bahan' => 'Siomay', 'jumlah' => 0, 'satuan' => 'Pcs', 'updated_at' => $now],
            (object) [
                'id' => null,
                'nama_bahan' => 'Kentang Goreng Beku (Kentang goreng & Mix platter)',
                'jumlah' => 0,
                'satuan' => 'kg',
                'updated_at' => $now,
            ],
            (object) ['id' => null, 'nama_bahan' => 'Tahu Walik', 'jumlah' => 0, 'satuan' => 'Pcs', 'updated_at' => $now],
            (object) [
                'id' => null,
                'nama_bahan' => 'Minyak Goreng (Makanan)',
                'jumlah' => 0,
                'satuan' => 'Liter',
                'updated_at' => $now,
            ],
            (object) [
                'id' => null,
                'nama_bahan' => 'Saus Sambal & Mayones (Makanan)',
                'jumlah' => 0,
                'satuan' => 'Botol',
                'updated_at' => $now,
            ],
        ]);

        $dataRekap = (isset($bahanBakus) && count($bahanBakus) > 0) ? $bahanBakus : $fallbackBahanBakus;
        $modeKelola = $isKelolaMode ?? request()->boolean('mode');
        $totalItem = count($dataRekap);
    @endphp

    <style>
        .pemesanan-style-wrap {
            font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #f4f6f5;
            min-height: calc(100vh - 60px);
        }

        .lp-card {
            background: #ffffff;
            border: 1px solid #e7ece9;
            border-radius: 10px;
            box-shadow: 0 1px 4px rgba(17, 24, 39, 0.03);
            overflow: hidden;
        }

        .lp-header {
            padding: 18px 22px 14px 22px;
            border-bottom: 1px solid #eef2ef;
            background: #ffffff;
        }

        .lp-title-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 2px;
        }

        .lp-title {
            font-size: 15px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
            line-height: 1.35;
        }

        .lp-subtitle {
            font-size: 11px;
            font-weight: 400;
            color: #9ca3af;
            margin: 0;
            line-height: 1.4;
        }

        .lp-badge-count {
            background-color: #f3f4f6;
            color: #4b5563;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            line-height: 1;
            white-space: nowrap;
        }

        .lp-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .lp-table thead th {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #9ca3af;
            background-color: #ffffff;
            border-bottom: 1px solid #edf0ee;
            padding: 12px 16px;
            white-space: nowrap;
        }

        .lp-table tbody td {
            font-size: 12px;
            font-weight: 400;
            color: #6b7280;
            padding: 13px 16px;
            border-bottom: 1px solid #f2f5f3;
            vertical-align: middle;
        }

        .lp-table tbody tr:last-child td {
            border-bottom: none;
        }

        .lp-table tbody tr:hover {
            background-color: #f9fbfa;
        }

        .lp-no {
            color: #9ca3af !important;
            font-size: 11.5px !important;
        }

        .lp-nama-bahan {
            color: #4b5563 !important;
            font-weight: 500 !important;
        }

        .lp-satuan {
            color: #6b7280 !important;
            font-size: 11.5px !important;
        }

        .lp-tanggal {
            color: #9ca3af !important;
            font-size: 11.5px !important;
            white-space: nowrap;
        }

        .lp-pill-stok {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 500;
            line-height: 1.2;
        }

        .lp-pill-aman {
            background-color: #e8f7ee;
            color: #2e8b57;
            border: 1px solid #cbead7;
        }

        .lp-pill-menipis {
            background-color: #fef6e4;
            color: #b7791f;
            border: 1px solid #f6e0a8;
        }

        .lp-pill-habis {
            background-color: #fdecec;
            color: #c53030;
            border: 1px solid #f8c6c6;
        }

        .lp-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            display: inline-block;
        }

        .lp-btn-outline-green {
            background-color: #ffffff;
            color: #2e8b57;
            border: 1px solid #9fd4b5;
            font-size: 11.5px;
            font-weight: 500;
            border-radius: 7px;
            padding: 5px 12px;
        }

        .lp-btn-outline-green:hover {
            background-color: #eef8f2;
            color: #1f6b40;
            border-color: #7ec49c;
        }

        #area-rekap-bahan-baku {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        #area-rekap-bahan-baku input,
        #area-rekap-bahan-baku textarea {
            -webkit-user-select: text;
            -moz-user-select: text;
            -ms-user-select: text;
            user-select: text;
        }
    </style>

    <div class="pemesanan-style-wrap px-4 py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3" role="alert">
                <div class="fw-semibold small">Pesan Sukses &amp; Verifikasi Ketersediaan Stok</div>
                <div class="small">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm mb-3">
                <div class="fw-semibold small mb-1">Validasi perubahan stok gagal:</div>
                <ul class="mb-0 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('laporan.bahan-baku.store') }}" method="POST" id="formRekapBahanBaku">
            @csrf
            <input type="hidden" name="added_item_name" id="added_item_name" value="">

            <div class="lp-card" id="area-rekap-bahan-baku">
                <div class="lp-header d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div>
                        <div class="lp-title-row">
                            <i class="bi bi-table text-secondary" style="font-size: 13px;"></i>
                            <h1 class="lp-title">Laporan Rekap Bahan Baku</h1>
                        </div>
                        <p class="lp-subtitle">
                            @if($modeKelola)
                                Mode kelola stok aktif — perbarui jumlah stok, tambah bahan baru, atau hapus item
                            @else
                                Data stok bahan baku CafeKita
                            @endif
                        </p>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        @if($modeKelola)
                            <a href="{{ route('laporan.bahan-baku.index') }}" class="btn btn-sm btn-outline-secondary"
                                style="font-size: 11.5px; border-radius: 7px;">
                                <i class="bi bi-eye me-1"></i> Selesai Kelola
                            </a>
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                data-bs-target="#modalTambahBahan" style="font-size: 11.5px; border-radius: 7px;">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Bahan
                            </button>
                            <button type="submit" class="btn btn-sm btn-success" style="font-size: 11.5px; border-radius: 7px;">
                                <i class="bi bi-check2 me-1"></i> Simpan Laporan
                            </button>
                        @else
                            <a href="{{ route('laporan.bahan-baku.index', ['mode' => 1]) }}" class="lp-btn-outline-green">
                                <i class="bi bi-sliders me-1"></i> Kelola Stok Bahan Baku
                            </a>
                        @endif

                        <span class="lp-badge-count">{{ $totalItem }} Data</span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="lp-table">
                        <thead>
                            <tr>
                                <th style="width: 56px;">No</th>
                                <th>Nama Bahan Baku</th>
                                <th style="width: 210px;">Stok Tersedia</th>
                                <th style="width: 115px;">Satuan</th>
                                <th style="width: 165px;">Terakhir Diperbarui</th>
                                @if($modeKelola)
                                    <th style="width: 110px;" class="text-center">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dataRekap as $index => $item)
                                @php
                                    $nilaiStok = old("items.$index.jumlah", $item->jumlah);
                                    $angkaStok = (float) $nilaiStok;

                                    if ($angkaStok <= 0) {
                                        $pillClass = 'lp-pill-habis';
                                        $dotColor = '#c53030';
                                    } elseif (
                                        $angkaStok
                                        <= 2
                                    ) {
                                        $pillClass = 'lp-pill-menipis';
                                        $dotColor = '#b7791f';
                                    } else {
                                        $pillClass = 'lp-pill-aman';
                                        $dotColor = '#2e8b57';
                                    }
                                    $formattedDate = $item->updated_at
                                        ? \Carbon\Carbon::parse($item->updated_at)->format('d-m-Y H:i')
                                        : '-';
                                @endphp
                                <tr>
                                    <td class="lp-no">{{ $index + 1 }}</td>
                                    <td class="lp-nama-bahan">
                                        {{ $item->nama_bahan }}
                                        <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id ?? '' }}">
                                        <input type="hidden" name="items[{{ $index }}][nama_bahan]"
                                            value="{{ $item->nama_bahan }}">
                                        <input type="hidden" name="items[{{ $index }}][satuan]" value="{{ $item->satuan }}">
                                    </td>
                                    <td>
                                        @if($modeKelola)
                                            <div class="input-group input-group-sm" style="max-width: 180px;">
                                                <input type="number" step="0.01" min="0" id="stok-input-{{ $index }}"
                                                    name="items[{{ $index }}][jumlah]" value="{{ $nilaiStok }}" class="form-control"
                                                    style="font-size: 12px;" required>
                                                <button type="button" class="btn btn-outline-success"
                                                    onclick="tambahStokCepat({{ $index }}, 1, @js($item->nama_bahan))"
                                                    title="Tambah +1 dan simpan">+1</button>
                                            </div>
                                        @else
                                            <span class="lp-pill-stok {{ $pillClass }}">
                                                <span class="lp-dot" style="background-color: {{ $dotColor }};"></span>
                                                {{ $nilaiStok }}
                                            </span>
                                            <input type="hidden" name="items[{{ $index }}][jumlah]" value="{{ $nilaiStok }}">
                                        @endif
                                    </td>
                                    <td class="lp-satuan">{{ $item->satuan }}</td>
                                    <td class="lp-tanggal">{{ $formattedDate }}</td>
                                    @if($modeKelola)
                                        <td class="text-center">
                                            @if(!empty($item->id))
                                                <div class="d-inline-flex gap-1">
                                                    <button type="button" class="btn btn-outline-warning btn-sm py-0 px-2"
                                                        onclick='bukaModalEdit(@json($item))' title="Edit Bahan Baku">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2"
                                                        onclick="hapusBahanBaku({{ $item->id }}, @js($item->nama_bahan))"
                                                        title="Hapus Bahan Baku">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $modeKelola ? 6 : 5 }}" class="text-center text-muted py-4">
                                        Belum ada data bahan baku.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </form>
    </div>

    @if($modeKelola)
        {{-- Modal Create / Tambah Bahan Baku --}}
        <div class="modal fade" id="modalTambahBahan" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('laporan.bahan-baku.store') }}" method="POST" class="modal-content border-0 shadow">
                    @csrf
                    <input type="hidden" name="single_create" value="1">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Tambah Bahan Baku Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Bahan Baku</label>
                            <input type="text" name="nama_bahan" class="form-control" required
                                placeholder="Contoh: Susu Kental Manis">
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label">Stok Awal</label>
                                <input type="number" step="0.01" min="0" name="jumlah" class="form-control" value="0" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Satuan</label>
                                <input type="text" name="satuan" class="form-control" required
                                    placeholder="Contoh: Botol / kg / Pcs">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Bahan Baku</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Update / Edit Bahan Baku --}}
        <div class="modal fade" id="modalEditBahan" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form id="formEditBahan" method="POST" class="modal-content border-0 shadow">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Edit Bahan Baku</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Bahan Baku</label>
                            <input type="text" name="nama_bahan" id="edit_nama_bahan" class="form-control" required>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label">Stok Tersedia</label>
                                <input type="number" step="0.01" min="0" name="jumlah" id="edit_jumlah" class="form-control"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Satuan</label>
                                <input type="text" name="satuan" id="edit_satuan" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">Update Bahan Baku</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Form Delete Terpisah (menghindari nested form) --}}
        <form id="formHapusBahan" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const areaRekap = document.getElementById('area-rekap-bahan-baku');
            if (areaRekap) {
                areaRekap.addEventListener('contextmenu', function (e) {
                    e.preventDefault();
                });

                areaRekap.addEventListener('copy', function (e) {
                    if (!e.target.closest('input, textarea')) {
                        e.preventDefault();
                    }
                });

                areaRekap.addEventListener('cut', function (e) {
                    if (!e.target.closest('input, textarea')) {
                        e.preventDefault();
                    }
                });

                areaRekap.addEventListener('selectstart', function (e) {
                    if (!e.target.closest('input, textarea')) {
                        e.preventDefault();
                    }
                });
            }
        });

        function tambahStokCepat(index, delta, namaBahan) {
            const input = document.getElementById('stok-input-' + index);
            const form = document.getElementById('formRekapBahanBaku');
            const addedNameInput = document.getElementById('added_item_name');
            if (!input || !form) return;

            const current = parseFloat(input.value) || 0;
            input.value = Math.max(0, +(current + delta).toFixed(2));

            if (addedNameInput) {
                addedNameInput.value = namaBahan || '';
            }

            form.submit();
        }

        function bukaModalEdit(item) {
            const form = document.getElementById('formEditBahan');
            const namaInput = document.getElementById('edit_nama_bahan');
            const jumlahInput = document.getElementById('edit_jumlah');
            const satuanInput = document.getElementById('edit_satuan');
            if (!form || !item || !item.id) return;

            form.action = `/laporan/bahan-baku/${item.id}`;
            namaInput.value = item.nama_bahan || '';
            jumlahInput.value = item.jumlah ?? 0;
            satuanInput.value = item.satuan || '';

            const modalEl = document.getElementById('modalEditBahan');
            if (modalEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        }

        function hapusBahanBaku(id, namaBahan) {
            if (!id) return;
            if (!confirm(`Yakin ingin menghapus bahan baku "${namaBahan}"?`)) return;

            const form = document.getElementById('formHapusBahan');
            if (!form) return;

            form.action = `/laporan/bahan-baku/${id}`;
            form.submit();
        }
    </script>
@endsection