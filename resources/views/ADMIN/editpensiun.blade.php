[14:53, 16/11/2025] Ivan: @extends('ADMIN.layouts.main')

@section('title', isset($pensiun) ? 'Edit Pengajuan Pensiun' : 'Form Edit Pensiun')

@section('artikel')
<div class="bg-white rounded-lg shadow p-6">
  <h1 class="text-2xl font-bold text-center mb-6 text-teal-700">
    {{ isset($pensiun) ? 'Edit Data Pengajuan Pensiun' : 'Form Edit Pensiun' }}
  </h1>

  <form 
    action="{{ isset($pensiun) ? route('admin.editpensiun.update', $pensiun->idpensiun) : route('admin.editpensiun.store') }}" 
    method="POST" 
    class="grid grid-cols-2 gap-6">
    
    @csrf
    @if(isset($pensiun))
      @method('PUT')
    @endif

    <!-- KIRI -->
    <div class="space-y-4">
      <div>
        <label class="block text-sm font-medium">Nomo…
[14:58, 16/11/2025] Ivan: detailpesertaaktif.blade.php >>>>> lihat 

@extends('ADMIN.layouts.main')   
@section('title', "DETAIL PENSIUNAN")

@section('breadcrumb')
    <p class="text-muted" style="font-size: 14px;">
        <a href="/kepensiunan" style="text-decoration:none; color:#555;">Kepensiunan</a> /
        <a href="#" style="text-decoration:none; color:#2994A4;">Detail Peserta</a>
    </p>
@endsection

@section('artikel')
<div class="container mt-4">

    <table class="table table-borderless mt-3" style="width:70%;">
        <tbody>
            <tr>
                <td>Nomor Peserta</td>
                <td>{{ $pensiun->idanggota }}</td>
            </tr>
            <tr>
                <td>Nama Peserta</td>
                <td>{{ $pensiun->peserta->nama ?? '-' }}</td>
     …
[15:10, 16/11/2025] Ivan: ubahpesertaaktif.blade.php

@extends('ADMIN.layouts.main')
@section('title', "Ubah Peserta Aktif")

@section('artikel')
    <div class="container d-flex justify-content-center mt-5">
        <div style="width: 100%; max-width: 700px;">

            <form method="POST" action="{{ route('admin.pensiun.update', $pensiun->idanggota) }}">
                @csrf

                <div class="form-group mb-3">
                    <label>Nomor Peserta</label>
                    <input type="text" name="nopensiun" class="form-control" value="{{ $pensiun->nopensiun }}" readonly>
                </div>

                <div class="form-group mb-3">
                    <label>Nama Peserta</label>
                    <input type="text" name="nama" class="form-control" val…
[15:12, 16/11/2025] Ivan: cekmanfaat.blade.php

@extends('ADMIN.layouts.main')

@section('title', 'Detail & Edit Manfaat Pensiun')

@section('artikel')
<div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-lg p-8 border border-gray-200">
    <h1 class="text-3xl font-extrabold mb-8 text-center text-teal-700 tracking-wide">
        Detail & Edit Pemberian Manfaat Pensiun
    </h1>

    <form action="{{ route('cekmanfaat.update', $manfaat->idpensiun) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Informasi Peserta --}}
        <div class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                <label class="text-sm font-semibold text-gray-700">No Peserta :</label>
                <input type="t…
[15:33, 16/11/2025] Ivan: pilihpensiun.blade.php

@extends('ADMIN.layouts.main')

@section('title', 'Riwayat Manfaat Pensiun - ' . ($mitra->nama_um ?? 'Mitra Tidak Diketahui'))

@section('breadcrumb')
    <p class="text-muted" style="font-size: 14px;">
        <a href="/kepensiunan" style="text-decoration:none; color:#555;">Kepensiunan</a> /
        <a href="/riwayatmanfaat" style="text-decoration:none; color:#2994A4;">Riwayat Manfaat</a> /
        <a href="{{ route('admin.pilihpensiun', ['idmitra' => $mitra->idmitra]) }}" style="text-decoration:none; color:#2994A4;">
            Peserta Pensiun - {{ $mitra->nama_um ?? '-' }}
        </a>
    </p>
@endsection

@section('artikel')
<div class="card">
    <div class="card-body">

        {{-- Tabs --}}
        <div class="riwayatpensiunmitra-tabs mb-4">
            <ul class="nav nav-pills justify-content-center" id="mitrapensiunTab">
                <li class="nav-item">
                    <a href="/lihatpensiun" class="nav-link">Daftar Pensiun</a>
                </li>
                <li class="nav-item">
                    <a href="/pemberianmanfaat" class="nav-link">Pemberian Manfaat</a>
                </li>
            </ul>
        </div>

        {{-- Form Pencarian --}}
        <form action="{{ route('admin.pilihpensiun', ['idmitra' => $mitra->idmitra]) }}" method="GET" class="form-inline mb-3">
            <input type="text" name="search" class="form-control mr-2" style="width:300px;"
                   placeholder="Cari nama peserta atau nomor pensiun" value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary" style="background-color:#2994A4">
                <i class="bi bi-search"></i> Cari
            </button>
        </form>

        {{-- Tabel Data Pensiun --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center" 
                   style="border-radius: 10px; overflow: hidden; border-collapse: separate; border-spacing: 0;">
                <thead style="background-color:#2994A4; color:white;">
                    <tr>
                        <th>No</th>
                        <th>Nomor Pensiun</th>
                        <th>Nama Peserta</th>
                        <th>Status Pensiun</th>
                        <th>Tanggal Pensiun</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pensiun as $index => $p)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $p->nopensiun }}</td>
                            <td>{{ $p->peserta->nama ?? '-' }}</td>
                            <td>{{ $p->statuspensiun ?? '-' }}</td>
                            <td>{{ $p->tmtpensiun ? $p->tmtpensiun->format('d-m-Y') : '-' }}</td>
                            <td>
                                <a href="{{ route('detailpesertapensiun', ['idanggota' => $p->peserta->idanggota]) }}" 
                                   class="btn btn-sm btn-info">Cek</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">Tidak ada peserta pensiun untuk mitra ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tombol Kembali --}}
        <div class="d-flex justify-content-start mt-4">
            <a href="{{ url()->previous() }}" class="btn btn-secondary px-4 py-2">
                Kembali
            </a>
        </div>

    </div>
</div>

<style>
    .riwayatpensiunmitra-tabs .nav-link {
        border-radius: 50px;
        padding: 10px 20px;
        margin: 0 5px;
        color: #2994A4;
        border: 1px solid #2994A4;
        transition: 0.3s;
    }
    .riwayatpensiunmitra-tabs .nav-link.active {
        background-color: #2994A4;
        color: white !important;
    }
    .riwayatpensiunmitra-tabs .nav-link:hover {
        background-color: #e6f4f5;
    }
</style>
@endsection