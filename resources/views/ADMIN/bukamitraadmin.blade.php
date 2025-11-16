@extends('ADMIN.layouts.main')

@section('title', 'Daftar Peserta')

@section('artikel')
<div class="container-fluid py-4">
    <div class="bg-white rounded shadow p-4">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">Kepesertaan</li>
                <li class="breadcrumb-item"><a href="/iuranpeserta">Iuran Peserta</a></li>
            </ol>
        </nav>

        <!-- Tombol Riwayat Iuran & Tunggakan -->
        <a href="{{ route('admin.riwayatiuran') }}" class="btn btn-success mb-3">
            <i class="bi bi-plus-lg"></i> Riwayat Iuran & Tunggakan
        </a>

        <!-- Search -->
        <div class="mb-3">
            <input type="text" class="form-control" placeholder="Silahkan Cari Unit Anda">
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>Unit</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mitras as $mitra)
                    <tr>
                        <td>{{ $mitra->nama_um }}</td>
                        <td>
                            <a href="/daftarpesertaiuranadmin/{{ $mitra->idmitra }}" 
                               class="btn btn-primary btn-sm">
                                Lihat Peserta
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" class="text-muted">Tidak ada mitra ditemukan untuk unit ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tombol Kembali -->
        <div class="mt-4">
            <a href="/menuadmin" class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </div>
</div>
@endsection