@extends('ADMIN.layouts.main')

@section('title', 'Daftar Peserta')

@section('artikel')
<main class="flex-1 p-6 bg-light overflow-auto">
    <div class="bg-white rounded shadow p-4 mx-auto" style="max-width: 900px;">

        <!-- Breadcrumb -->
        <p class="text-muted mb-3">
            Peserta > Lihat Detail > <span class="text-primary">Tanggungan</span>
        </p>

        <!-- Title -->
        <h1 class="h4 font-weight-bold text-center mb-4">Anggota Keluarga / Tanggungan / Waris</h1>

        <!-- Tabs -->
        <div class="d-flex justify-content-center mb-4">
            <a href="{{ url('/detailpesertaadmin/' . $peserta->idanggota) }}"
               class="btn btn-info text-white mr-2">Detail</a>

            <a href="{{ url('/tanggunganpesertaadmin/' . $peserta->idanggota) }}"
               class="btn btn-secondary mr-2">Tanggungan</a>

            <a href="{{ route('ahliwarispesertaadmin', ['idanggota' => $peserta->idanggota]) }}"
               class="btn btn-info text-white">Ahli Waris</a>
        </div>

        <!-- Data Peserta -->
        <div class="bg-white p-4 rounded shadow mb-4">
            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="small">Nomor Peserta</label>
                    <input class="form-control" value="{{ $peserta->nopeserta }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="small">Nama Peserta</label>
                    <input class="form-control" value="{{ $peserta->nama }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="small">Status Nikah</label>
                    <input class="form-control" value="{{ $peserta->statusnikah }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="small">Mitra / Pemberi Kerja</label>
                    <input class="form-control" value="{{ $peserta->mitra->nama_um ?? '-' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="small">Unit Kerja</label>
                    <input class="form-control" value="{{ $peserta->unit->nama_um ?? '-' }}" readonly>
                </div>

            </div>
        </div>

        <!-- Tambah -->
        <a href="{{ route('keluarga.create', $peserta->idanggota) }}"
           class="btn btn-success mb-3">+ Tambah Anggota Keluarga</a>

        <!-- Table -->
        <table class="table table-bordered table-striped text-center">
            <thead class="bg-info text-white">
                <tr>
                    <th>Nama</th>
                    <th>Tempat / Tgl Lahir</th>
                    <th>JK</th>
                    <th>Hubungan</th>
                    <th>Status</th>
                    <th>Waris</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($keluarga as $k)
                <tr>
                    <td>{{ $k->nm_keluarga }}</td>
                    <td>{{ $k->tempatlahir }} / {{ $k->tgllahir }}</td>
                    <td>{{ $k->jeniskelamin }}</td>
                    <td>{{ $k->hubungan }}</td>
                    <td>{{ $k->statushidup ? 'Hidup' : 'Meninggal' }}</td>
                    <td>{{ $k->bolehwaris ? 'Ya' : 'Tidak' }}</td>
                    <td>
                        <div class="d-flex justify-content-center">

                            <a href="/editanggotaahliwarispesertaadmin/{{ $k->idkeluarga }}"
                               class="btn btn-sm btn-info text-white mr-2">Ubah</a>

                            <form action="{{ route('keluarga.destroy', $k->idkeluarga) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>

                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-muted py-3">Belum ada data keluarga</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Tombol -->
        <div class="d-flex justify-content-between mt-4">
            <a href="/daftarpesertaadmin" class="btn btn-secondary">
                Kembali
            </a>

            <a href="{{ route('cetakKeluarga', $peserta->idanggota) }}"
               class="btn btn-info text-white">
                Cetak Keluarga
            </a>
        </div>

    </div>
</main>
@endsection
