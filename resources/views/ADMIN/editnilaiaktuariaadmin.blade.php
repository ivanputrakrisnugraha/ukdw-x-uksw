@extends('ADMIN.layouts.main')

@section('title', 'Edit Nilai Aktuaria')

@section('breadcrumb')
<p class="text-muted small">
    <a href="/nilaiaktuariaadmin" class="text-primary">Nilai Aktuaria</a> /
    <span>Edit</span>
</p>
@endsection

@section('artikel')
<h1 class="h4 font-weight-bold mb-4">EDIT NILAI AKTUARIA</h1>

<div class="bg-white p-4 shadow rounded">
    <form action="{{ route('nilaiaktuaria.update', $nilai->idaktuaria) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Tahun Aktuaria & Nama Mitra -->
        <div class="form-row mb-3">
            <div class="form-group col-md-6">
                <label class="font-weight-bold">Tahun Aktuaria</label>
                <input type="text" name="thnaktuaria"
                       value="{{ $nilai->thnaktuaria }}" readonly
                       class="form-control bg-light">
            </div>

            <div class="form-group col-md-6">
                <label class="font-weight-bold">Nama Mitra</label>
                <input type="text"
                       value="{{ $mitra->nama_um ?? '' }}" readonly
                       class="form-control bg-light">
            </div>
        </div>

        <!-- IP, IPK, Nilai Tambahan -->
        <div class="form-row mb-3">
            <div class="form-group col-md-4">
                <label class="font-weight-bold">IP</label>
                <input type="number" step="0.01" name="ip"
                       value="{{ $nilai->ip }}" required
                       class="form-control">
            </div>

            <div class="form-group col-md-4">
                <label class="font-weight-bold">IPK</label>
                <input type="number" step="0.01" name="ipk"
                       value="{{ $nilai->ipk }}" required
                       class="form-control">
            </div>

            <div class="form-group col-md-4">
                <label class="font-weight-bold">Nilai Tambahan</label>
                <input type="number" step="0.01" name="nilaitambahan"
                       value="{{ $nilai->nilaitambahan }}"
                       class="form-control">
            </div>
        </div>

        <!-- Bulan Berlaku & Tahun Berlaku -->
        <div class="form-row mb-3">
            <div class="form-group col-md-6">
                <label class="font-weight-bold">Bulan Berlaku</label>
                <input type="number" min="1" max="12" name="blnberlaku"
                       value="{{ $nilai->blnberlaku }}" required
                       class="form-control">
            </div>

            <div class="form-group col-md-6">
                <label class="font-weight-bold">Tahun Berlaku</label>
                <input type="number" name="thnberlaku"
                       value="{{ $nilai->thnberlaku }}" required
                       class="form-control">
            </div>
        </div>

        <!-- Tombol -->
        <div class="mt-4 d-flex">
            <button type="submit" class="btn btn-success mr-3">
                💾 Simpan Perubahan
            </button>

            <a href="{{ url('/datanilaiaktuariaadmin?idunit=' . $mitra->idunit) }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
