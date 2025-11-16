@extends('ADMIN.layouts.main')

@section('title', 'Daftar Peserta')

@section('artikel')
<main class="flex-1 bg-light p-4" style="overflow-y:auto;">
    <div class="bg-white rounded shadow p-4">

        <h1 class="h4 font-weight-bold text-center mb-3">Detail Peserta</h1>

        <p class="text-muted mb-3">Peserta > Lihat Detail > Ahli Waris</p>

        <!-- Tabs -->
        <div class="d-flex justify-content-center mb-4">
            <a href="{{ url('/detailpesertaadmin/' . $peserta->idanggota) }}"
                class="btn btn-info text-white mr-2">Detail</a>

            <a href="{{ url('/tanggunganpesertaadmin/' . $peserta->idanggota) }}"
                class="btn btn-info text-white mr-2">Tanggungan</a>

            <a href="{{ url('/ahliwarispesertaadmin/' . $peserta->idanggota) }}"
                class="btn btn-secondary">Ahli Waris</a>
        </div>

        <!-- Data Peserta -->
        <div class="bg-white p-3 rounded shadow mb-4">
            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold">Nomor Peserta</label>
                    <input type="text" class="form-control bg-light" value="{{ $peserta->nopeserta }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold">Mitra / Pemberi Kerja</label>
                    <input type="text" class="form-control bg-light" value="{{ $peserta->mitra->nama_um ?? '-' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold">Nama Peserta</label>
                    <input type="text" class="form-control bg-light" value="{{ $peserta->nama }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold">Unit Kerja</label>
                    <input type="text" class="form-control bg-light" value="{{ $peserta->unit->nama_um ?? '-' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold">Status Nikah</label>
                    <input type="text" class="form-control bg-light" value="{{ $peserta->statusnikah ?? '-' }}" readonly>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold">Status Waris</label>
                    <input type="text" class="form-control bg-light" value="Aktif" readonly>
                </div>

            </div>
        </div>

        <h2 class="font-weight-bold mt-4 mb-2">Daftar Anggota Keluarga</h2>

        <div class="bg-white rounded shadow">
            <table class="table table-bordered table-striped">
                <thead class="bg-info text-white">
                    <tr>
                        <th>Nama Lengkap</th>
                        <th>Tempat/Tgl Lahir</th>
                        <th>Jenis Kelamin</th>
                        <th>Hubungan</th>
                        <th>Status Hidup</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($keluarga as $kel)
                    <tr>
                        <td>{{ $kel->nm_keluarga }}</td>
                        <td>
                            {{ $kel->tempatlahir }} /
                            {{ $kel->tgllahir ? \Carbon\Carbon::parse($kel->tgllahir)->format('Y-m-d') : '-' }}
                        </td>
                        <td>{{ $kel->jeniskelamin }}</td>
                        <td>{{ $kel->hubungan }}</td>
                        <td>{{ $kel->statushidup ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">
                            Tidak ada anggota keluarga untuk peserta ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <a href="/daftarpesertaadmin" class="btn btn-secondary">Kembali</a>
        </div>

    </div>
</main>
@endsection
