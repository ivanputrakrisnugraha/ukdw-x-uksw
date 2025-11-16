@extends('ADMIN.layouts.main')

@section('title', 'Tambah Nilai Aktuaria')

@section('breadcrumb')
<p class="text-muted small">
    <a href="/nilaiaktuariaadmin" class="text-primary">Nilai Aktuaria</a> /
    <span>Tambah</span>
</p>
@endsection

@section('artikel')

<h1 class="h3 font-weight-bold mb-4">TAMBAH NILAI AKTUARIA</h1>

<form action="{{ route('nilaiaktuaria.store') }}" method="POST" class="w-100" style="max-width: 550px;">
    @csrf

    <!-- ID Unit -->
    <div class="form-group">
        <label class="font-weight-bold">ID Unit</label>
        <input type="text" name="idunit" value="{{ $mitra->idunit }}" readonly
               class="form-control bg-light text-muted">
    </div>

    <!-- Nama Mitra -->
    <div class="form-group">
        <label class="font-weight-bold">Nama Mitra</label>
        <input type="text" value="{{ $mitra->nama_um }}" readonly
               class="form-control bg-light text-muted">
    </div>

    <!-- Tahun Aktuaria -->
    <div class="form-group">
        <label class="font-weight-bold">Tahun Aktuaria</label>
        <input type="number" name="thnaktuaria" placeholder="Masukkan tahun aktuaria"
               class="form-control" required>
    </div>

    <!-- Bulan Berlaku -->
    <div class="form-group">
        <label class="font-weight-bold">Bulan Berlaku</label>
        <input type="number" name="blnberlaku" placeholder="Masukkan bulan berlaku (1–12)"
               class="form-control" required>
    </div>

    <!-- Tahun Berlaku -->
    <div class="form-group">
        <label class="font-weight-bold">Tahun Berlaku</label>
        <input type="number" name="thnberlaku" placeholder="Masukkan tahun berlaku"
               class="form-control" required>
    </div>

    <!-- IP -->
    <div class="form-group">
        <label class="font-weight-bold">IP</label>
        <input type="number" name="ip" step="0.01" placeholder="Masukkan nilai IP"
               class="form-control" required>
    </div>

    <!-- IPK -->
    <div class="form-group">
        <label class="font-weight-bold">IPK</label>
        <input type="number" name="ipk" step="0.01" placeholder="Masukkan nilai IPK"
               class="form-control" required>
    </div>

    <!-- Nilai Tambahan -->
    <div class="form-group">
        <label class="font-weight-bold">Nilai Tambahan</label>
        <input type="number" name="nilaitambahan" step="0.01"
               placeholder="Masukkan nilai tambahan (opsional)"
               class="form-control">
    </div>

    <!-- Tombol -->
    <div class="d-flex align-items-center mt-4">

        <button type="submit" class="btn btn-info mr-3">
            💾 Simpan Data
        </button>

        <a href="/datanilaiaktuariaadmin?idunit={{ $mitra->idunit }}"
           class="btn btn-secondary">
            ↩️ Kembali
        </a>

    </div>

</form>

@endsection
