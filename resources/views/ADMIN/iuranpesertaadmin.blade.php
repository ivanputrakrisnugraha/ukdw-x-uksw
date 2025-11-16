@extends('ADMIN.layouts.main')

@section('title', 'Iuran Peserta')

@section('artikel')

<div class="mb-3 text-muted">
    Kepesertaan > <span class="text-primary fw-semibold">Iuran Peserta</span>
</div>

<!-- Tombol Riwayat -->
<a href="{{ route('admin.riwayatiuran') }}" class="btn btn-success mb-3">
    <i class="bi bi-plus-lg"></i> Riwayat Iuran & Tunggakan
</a>

<!-- Input Pencarian -->
<div class="mb-3">
    <input 
        type="text" 
        class="form-control" 
        placeholder="Silahkan Masukan Kode/Nama Peserta"
    >
</div>

<!-- Tabel -->
<div class="table-responsive shadow rounded bg-white">
    <table class="table table-bordered table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th class="text-center">No</th>
                <th>Mitra</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mitras as $m)
            <tr>
                <td class="text-center">{{ $m->idunit }}</td>
                <td>{{ $m->nama_um }}</td>
                <td class="text-center">
                    <a href="{{ url('/bukamitraadmin/'.$m->idunit) }}" class="btn btn-success btn-sm">
                        Buka
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center text-muted py-4">
                    Tidak ada data mitra.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
