@extends('ADMIN.layouts.main')

@section('title', 'Daftar Peserta')

@section('artikel')
<div class="container mt-4">

    <div class="card shadow-sm">
        <div class="card-body">

            <!-- Tombol Tambah Peserta -->
            <div class="mb-3">
                <a href="/pendaftaranpesertaadmin" class="btn btn-success text-white">
                    ➕ Tambah Peserta
                </a>
            </div>

            <!-- Form Filter dan Search -->
            <form action="{{ route('peserta.index') }}" method="GET" class="form-row mb-3">

                <!-- Filter -->
                <div class="form-group col-md-3">
                    <select name="filter" class="form-control">
                        <option value="">Filter Berdasarkan</option>
                        <option value="Nomor" {{ $filter == 'Nomor' ? 'selected' : '' }}>Nomor</option>
                        <option value="Nama" {{ $filter == 'Nama' ? 'selected' : '' }}>Nama</option>
                        <option value="Mitra" {{ $filter == 'Mitra' ? 'selected' : '' }}>Mitra</option>
                    </select>
                </div>

                <!-- Input Search -->
                <div class="form-group col-md-6">
                    <input type="text" name="search" value="{{ $search }}" 
                        placeholder="Masukkan data peserta..." 
                        class="form-control">
                </div>

                <!-- Tombol Cari & Reset -->
                <div class="form-group col-md-3 d-flex">
                    <button type="submit" class="btn btn-primary w-50 mr-2">Cari</button>
                    <a href="{{ route('peserta.index') }}" class="btn btn-secondary w-50">Reset</a>
                </div>
            </form>

            <!-- Tabel Peserta -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center">
                    <thead style="background:#2994A4; color:white;">
                        <tr>
                            <th>No</th>
                            <th>No Peserta</th>
                            <th>Nama Peserta</th>
                            <th>Mitra</th>
                            <th>Unit</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($peserta as $p)
                            <tr>
                                <td>{{ $loop->iteration + ($peserta->currentPage() - 1) * $peserta->perPage() }}</td>
                                <td>{{ $p->nopeserta }}</td>
                                <td>{{ $p->nama }}</td>
                                <td>{{ $p->mitra->nama_um ?? '-' }}</td>
                                <td>{{ $p->unit->nama_um ?? '-' }}</td>
                                <td>{{ $p->statuspeserta }}</td>

                                <td class="d-flex justify-content-center">

                                    <!-- Edit -->
                                    <a href="{{ route('peserta.edit', ['idanggota' => $p->idanggota]) }}"
                                       class="btn btn-warning btn-sm mr-1">
                                        Ubah
                                    </a>

                                    <!-- Hapus -->
                                    <form action="{{ route('peserta.destroy', $p->idanggota) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm mr-1">Hapus</button>
                                    </form>

                                    <!-- Detail -->
                                    <a href="{{ route('peserta.showDetail', ['idanggota' => $p->idanggota]) }}" 
                                       class="btn btn-info btn-sm text-white">
                                        Detail
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-muted py-3">Tidak ada data peserta.</td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $peserta->appends(request()->query())->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
