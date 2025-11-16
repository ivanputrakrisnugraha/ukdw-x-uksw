@extends('ADMIN.layouts.main')

@section('title', 'Detail Terminasi Pensiun')

@section('breadcrumb')
<p class="text-muted" style="font-size: 14px;">
    <a href="/kepensiunan" style="text-decoration:none; color:#555;">Kepensiunan</a> /
    <a href="/daftarterminasiadmin" style="text-decoration:none; color:#2994A4;">Daftar Terminasi</a>
</p>
@endsection

@section('artikel')
<div class="bg-white rounded shadow p-4">
    <h1 class="mb-4 font-weight-bold" style="font-size: 24px;">Detail Terminasi Pensiun</h1>

    <div class="row text-sm">
        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">Nomor Peserta</label>
            <input type="text" value="{{ $pensiun->peserta->nopeserta ?? '-' }}" readonly class="form-control bg-light">
        </div>
        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">No Pensiun</label>
            <input type="text" value="{{ $pensiun->nopensiun ?? '-' }}" readonly class="form-control bg-light">
        </div>

        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">Nama Peserta</label>
            <input type="text" value="{{ $pensiun->peserta->nama ?? '-' }}" readonly class="form-control bg-light">
        </div>
        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">No KTP/Passpor</label>
            <input type="text" value="{{ $pensiun->peserta->nopeserta ?? '-' }}" readonly class="form-control bg-light">
        </div>

        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">Tempat Lahir</label>
            <input type="text" value="{{ $pensiun->peserta->tempatlahir ?? '-' }}" readonly class="form-control bg-light">
        </div>
        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">Jenis Kelamin</label>
            <input type="text" value="{{ $pensiun->peserta->jeniskelamin ?? '-' }}" readonly class="form-control bg-light">
        </div>

        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">Tanggal Lahir</label>
            <input type="text" value="{{ optional($pensiun->peserta->tgllahir)->format('d-m-Y') ?? '-' }}" readonly class="form-control bg-light">
        </div>
        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">Alamat</label>
            <input type="text" value="{{ $pensiun->peserta->alamatterakhir ?? '-' }}" readonly class="form-control bg-light">
        </div>

        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">Kelurahan</label>
            <input type="text" value="{{ $pensiun->peserta->kelurahan ?? '-' }}" readonly class="form-control bg-light">
        </div>
        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">Kecamatan</label>
            <input type="text" value="{{ $pensiun->peserta->kecamatan ?? '-' }}" readonly class="form-control bg-light">
        </div>

        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">Kota</label>
            <input type="text" value="{{ $pensiun->peserta->kotakab ?? '-' }}" readonly class="form-control bg-light">
        </div>
        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">Provinsi</label>
            <input type="text" value="{{ $pensiun->peserta->provinsi ?? '-' }}" readonly class="form-control bg-light">
        </div>

        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">Pekerjaan</label>
            <input type="text" value="{{ $pensiun->peserta->pkerjaanakhir ?? '-' }}" readonly class="form-control bg-light">
        </div>
        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">Unit</label>
            <input type="text" value="{{ $pensiun->peserta->unit->nama_um ?? '-' }}" readonly class="form-control bg-light">
        </div>

        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">Tgl Pensiun</label>
            <input type="text" value="{{ optional($pensiun->tmtpensiun)->format('d-m-Y') ?? '-' }}" readonly class="form-control bg-light">
        </div>
        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">Tanggal Terminasi</label>
            <input type="text" value="{{ optional($pensiun->tglterminasi)->format('d-m-Y') ?? '-' }}" readonly class="form-control bg-light">
        </div>

        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">Total Iuran</label>
            <input type="text" value="Rp {{ number_format($pensiun->peserta->total_iuran ?? 0, 0, ',', '.') }}" readonly class="form-control bg-light">
        </div>
        <div class="col-md-6 mb-3">
            <label class="font-weight-medium">Total Manfaat</label>
            <input type="text" value="Rp {{ number_format($pensiun->mpakhir ?? 0, 0, ',', '.') }}" readonly class="form-control bg-light">
        </div>
    </div>

    <div class="mt-3">
        <a href="/terminasipensiun" class="btn text-white shadow" style="background:#2994A4;">
            Kembali
        </a>
    </div>
</div>
@endsection
