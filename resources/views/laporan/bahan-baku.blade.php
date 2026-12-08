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
    @endphp

    <style>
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

    <div class="container-fluid px-4 py-4">
        <form action="{{ route('laporan.bahan-baku.store') }}" method="POST" id="formRekapBahanBaku">
            @csrf
            <input type="hidden" name="added_item_name" id="added_item_name" value="">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark">Laporan Rekap Bahan Baku</h2>
                    <p class="text-muted mb-0">
                        @if($modeKelola)
                            Mode Kelola Stok Aktif: tambah bahan baku baru, periksa detail, ubah stok, atau hapus item yang
                            tidak diperlukan.
                        @else
                            Daftar stok bahan baku CafeKita. Klik <strong>Kelola Stok Bahan Baku</strong> untuk memperbarui atau
                            menambah stok.
                        @endif
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @if($modeKelola)
                        <a href="{{ route('laporan.bahan-baku.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-eye me-1"></i> Selesai Kelola
                        </a>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahBahan">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Bahan Baku
                        </button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Simpan Laporan
                        </button>
                    @else
                        <a href="{{ route('laporan.bahan-baku.index', ['mode' => 1]) }}" class="btn btn-outline-success">
                            <i class="fas fa-boxes-stacked me-1"></i> Kelola Stok Bahan Baku
                        </a>
                    @endif
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <div class="fw-semibold">Pesan Sukses &amp; Verifikasi Ketersediaan Stok</div>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <div class="fw-semibold mb-1">Validasi perubahan stok gagal:</div>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow-sm border-0" id="area-rekap-bahan-baku">
                <div class="card-body">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama Bahan Baku</th>
                                <th style="width: 210px;">Stok Tersedia</th>
                                <th style="width: 110px;">Satuan</th>
                                <th style="width: 190px;">Terakhir Diperbarui</th>
                                @if($modeKelola)
                                    <th style="width: 120px;" class="text-center">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dataRekap as $index => $item)
                                @php $nilaiStok = old("items.$index.jumlah", $item->jumlah); @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        {{ $item->nama_bahan }}
                                        <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id ?? '' }}">
                                        <input type="hidden" name="items[{{ $index }}][nama_bahan]"
                                            value="{{ $item->nama_bahan }}">
                                        <input type="hidden" name="items[{{ $index }}][satuan]" value="{{ $item->satuan }}">
                                    </td>
                                    <td>
                                        @if($modeKelola)
                                            <div class="input-group input-group-sm">
                                                <input type="number" step="0.01" min="0" id="stok-input-{{ $index }}"
                                                    name="items[{{ $index }}][jumlah]" value="{{ $nilaiStok }}" class="form-control"
                                                    required>
                                                <button type="button" class="btn btn-outline-secondary"
                                                    onclick="tambahStokCepat({{ $index }}, 1, @js($item->nama_bahan))"
                                                    title="Tambah +1 dan simpan">+1</button>
                                            </div>
                                        @else
                                            <span class="fw-semibold text-dark">{{ $nilaiStok }}</span>
                                            <input type="hidden" name="items[{{ $index }}][jumlah]" value="{{ $nilaiStok }}">
                                        @endif
                                    </td>
                                    <td>{{ $item->satuan }}</td>
                                    <td>{{ $item->updated_at }}</td>
                                    @if($modeKelola)
                                        <td class="text-center">
                                            @if(!empty($item->id))
                                                <div class="d-inline-flex gap-1">
                                                    <button type="button" class="btn btn-warning btn-sm"
                                                        onclick='bukaModalEdit(@json($item))' title="Edit Bahan Baku">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-danger btn-sm"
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
                                    <td colspan="{{ $modeKelola ? 6 : 5 }}" class="text-center text-muted">Belum ada data bahan
                                        baku.</td>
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
                <form action="{{ route('laporan.bahan-baku.store') }}" method="POST" class="modal-content">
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
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Bahan Baku</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Update / Edit Bahan Baku --}}
        <div class="modal fade" id="modalEditBahan" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form id="formEditBahan" method="POST" class="modal-content">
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
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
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